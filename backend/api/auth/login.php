<?php

header('Content-Type: application/json');
header('Cache-Control: no-store');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'error' => 'Method not allowed.'
    ]);
    exit;
}

require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../config/session.php';

// Read request data
$data = json_decode(
    file_get_contents('php://input'),
    true
);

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

$email = strtolower(trim($data['email']));
$password = $data['password'];

if ($email === '' || $password === '') {
    http_response_code(400);
    echo json_encode([
        'error' => 'Email and password are required.'
    ]);
    exit;
}

try {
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
    if (
        !$user ||
        !password_verify(
            $password,
            $user['password_hash']
        )
    ) {
        http_response_code(401);
        echo json_encode([
            'error' => 'Invalid email or password.'
        ]);
        exit;
    }

    // Generate a new session ID after login
    session_regenerate_id(true);

    $_SESSION = [];
    $_SESSION['user_id'] = (int) $user['user_id'];

    echo json_encode([
        'message' => 'Login successful.',
        'user' => [
            'user_id' => (int) $user['user_id'],
            'first_name' => $user['first_name'],
            'last_name' => $user['last_name'],
            'email' => $user['email']
        ]
    ]);

} catch (PDOException $e) {
    error_log($e->getMessage());

    http_response_code(500);
    echo json_encode([
        'error' => 'Unable to log in.'
    ]);
}