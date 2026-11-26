<?php
// Lock IP first, then account, to serialize concurrent attempts.
function beginLoginLimit(PDO $pdo, string $email): array
{
    $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $keys = [hash('sha256', 'ip:' . $ip), hash('sha256', 'account:' . $email)];
    $now = time();
    $pdo->beginTransaction();
    $insert = $pdo->prepare('INSERT INTO login_limits (limit_key, failures, window_start) VALUES (?, 0, ?) ON DUPLICATE KEY UPDATE limit_key = limit_key');
    $select = $pdo->prepare('SELECT failures, window_start FROM login_limits WHERE limit_key = ? FOR UPDATE');
    $reset = $pdo->prepare('UPDATE login_limits SET failures = 0, window_start = ? WHERE limit_key = ?');
    $retry = 0;
    foreach ($keys as $i => $key) {
        $insert->execute([$key, $now]);
        $select->execute([$key]);
        $row = $select->fetch();
        $elapsed = $now - (int) $row['window_start'];
        if ($elapsed >= 900) {
            $reset->execute([$now, $key]);
        } elseif ((int) $row['failures'] >= ($i === 0 ? 30 : 5)) {
            $retry = max($retry, 900 - $elapsed);
        }
    }
    if ($retry > 0) {
        $pdo->commit();
        header('Retry-After: ' . $retry);
        requestError(429, 'Too many login attempts. Please try again later.');
    }
    return $keys;
}

function finishLoginLimit(PDO $pdo, array $keys, bool $success): void
{
    if ($success) {
        $stmt = $pdo->prepare('UPDATE login_limits SET failures = 0, window_start = ? WHERE limit_key = ?');
        $stmt->execute([time(), $keys[1]]);
    } else {
        $stmt = $pdo->prepare('UPDATE login_limits SET failures = failures + 1 WHERE limit_key = ?');
        foreach ($keys as $key) { $stmt->execute([$key]); }
    }
    $pdo->commit();
}
