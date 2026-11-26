<?php

// Track failed logins in MySQL so opening a new browser session cannot reset the limits.
// Lock IP first, then account, to serialize concurrent attempts.
// Check both the IP address and account before checking the password.
function beginLoginLimit(PDO $pdo, string $email): array
{
    // Use the address reported by the server rather than a client-supplied forwarding header.
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    // Hash the identifiers instead of storing the email and IP address directly.
    $keys = [hash('sha256', 'ip:' . $ip), hash('sha256', 'account:' . $email)];
    $now = time();
    // Keep the counters locked until the login result is recorded.
    $pdo->beginTransaction();
    $insert = $pdo->prepare('INSERT INTO login_limits (limit_key, failures, window_start) VALUES (?, 0, ?) ON DUPLICATE KEY UPDATE limit_key = limit_key');
    $select = $pdo->prepare('SELECT failures, window_start FROM login_limits WHERE limit_key = ? FOR UPDATE');
    $reset = $pdo->prepare('UPDATE login_limits SET failures = 0, window_start = ? WHERE limit_key = ?');
    $retry = 0;
    // Create missing counters and check each limit in a consistent order.
    foreach ($keys as $i => $key) {
        $insert->execute([$key, $now]);
        $select->execute([$key]);
        $row = $select->fetch();
        $elapsed = $now - (int) $row['window_start'];
        // Start a new window after 15 minutes; otherwise allow 30 IP failures or 5 account failures.
        if ($elapsed >= 900) {
            $reset->execute([$now, $key]);
        } elseif ((int) $row['failures'] >= ($i === 0 ? 30 : 5)) {
            $retry = max($retry, 900 - $elapsed);
        }
    }
    // Tell the client how many seconds remain before it can try again.
    if ($retry > 0) {
        $pdo->commit();
        header('Retry-After: ' . $retry);
        requestError(429, 'Too many login attempts. Please try again later.');
    }
    return $keys;
}

// Record the login result and release the database locks.
function finishLoginLimit(PDO $pdo, array $keys, bool $success): void
{
    // A successful login clears the account counter but leaves the IP counter intact.
    if ($success) {
        $stmt = $pdo->prepare('UPDATE login_limits SET failures = 0, window_start = ? WHERE limit_key = ?');
        $stmt->execute([time(), $keys[1]]);
    // A failed login increases both counters.
    } else {
        $stmt = $pdo->prepare('UPDATE login_limits SET failures = failures + 1 WHERE limit_key = ?');
        foreach ($keys as $key) { $stmt->execute([$key]); }
    }
    $pdo->commit();
}
