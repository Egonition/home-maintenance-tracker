<?php

// Verify login details and start an authenticated session.

// Return JSON to the frontend and prevent caching of the response.
header('Content-Type: application/json');
header('Cache-Control: no-store');

// Locate the shared backend files for this installation.
require_once __DIR__ . '/../bootstrap.php';
require_once HMT_BACKEND_ROOT . '/helpers/request.php';

requireMethod('POST');
rejectCrossSiteRequest();

require_once HMT_BACKEND_ROOT . '/helpers/csrf.php';
requireCsrf();

// Read the submitted email and password from the JSON request.
$data = readJsonRequest();

require_once HMT_BACKEND_ROOT . '/config/database.php';

if (
    !is_array($data) ||
    !isset($data['email'], $data['password']) ||
    !is_string($data['email']) ||
    !is_string($data['password'])
) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Email and password are required.'
    ]);
    exit;
}

// Normalize the email so capitalization and surrounding spaces do not matter.
$email = strtolower(trim($data['email']));
$password = $data['password'];

if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 255 ||
    $password === '' ||
    strlen($password) > 72 ||
    strpos($password, "\0") !== false
) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Invalid email or password.'
    ]);
    exit;
}

require_once HMT_BACKEND_ROOT . '/helpers/rate_limit.php';

try {
    // Check account and IP login limits before looking up the user.
    $limits = beginLoginLimit($pdo, $email);
    // Find the user by email
    $stmt = $pdo->prepare(
        'SELECT user_id, first_name, last_name,
                email, password_hash
         FROM users
         WHERE email = ?'
    );

    $stmt->execute([$email]);

    $user = $stmt->fetch();

    // Verify the email and password
    // Use a fallback hash for missing accounts to reduce timing differences.
    $valid = password_verify($password, $user['password_hash'] ?? '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi');
    if (!$user || !$valid) {
        finishLoginLimit($pdo, $limits, false);
        http_response_code(401);
        echo json_encode([
            'error' => 'Invalid email or password.'
        ]);
        exit;
    }

    // Record the successful login before creating the authenticated session.
    finishLoginLimit($pdo, $limits, true);

    // Generate a new session ID after login
    session_regenerate_id(true);

    // Replace old session data with the logged-in user and session timestamps.
    $_SESSION = [];
    $_SESSION['user_id'] = (int) $user['user_id'];
    $_SESSION['created_at'] = time();
    $_SESSION['last_activity'] = time();

    echo json_encode([
        'message' => 'Login successful.',
        'user' => [
            'user_id' => (int) $user['user_id'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email']
        ]
    ]);

} catch (Throwable $e) {
    if ($pdo->inTransaction()) { $pdo->rollBack(); }
    // Log technical details on the server instead of exposing them to the frontend.
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        'error' => 'Unable to log in.'
    ]);
}