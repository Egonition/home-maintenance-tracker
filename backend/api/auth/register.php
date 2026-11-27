<?php

// Validate registration details and create a new user account.

// Return JSON to the frontend and prevent caching of the response.
header('Content-Type: application/json');
header('Cache-Control: no-store');

// Locate the shared backend files for this installation.
require_once __DIR__ . '/../bootstrap.php';
require_once HMT_BACKEND_ROOT . '/helpers/request.php';

requireMethod('POST');
rejectCrossSiteRequest();

require_once HMT_BACKEND_ROOT . '/helpers/csrf.php';
// Check the session security token before accepting registration.
requireCsrf();

$data = readJsonRequest();

require_once HMT_BACKEND_ROOT . '/config/database.php';

// Validate input types
foreach (['first_name', 'last_name', 'email', 'password'] as $field) {
    if (!isset($data[$field]) || !is_string($data[$field])) {
        http_response_code(400);
        echo json_encode([
            'error' => 'All fields are required.'
        ]);
        exit;
    }
}

// Retrieve registration information
$firstName = trim($data['first_name']);
$lastName = trim($data['last_name']);
$email = strtolower(trim($data['email']));
$password = $data['password'];

// Validate required fields
if (
    $firstName === '' ||
    $lastName === '' ||
    $email === '' ||
    $password === ''
) {
    http_response_code(400);
    echo json_encode([
        'error' => 'All fields are required.'
    ]);
    exit;
}

// Validate name lengths
if (
    mb_strlen($firstName) > 50 ||
    mb_strlen($lastName) > 50
) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Names cannot exceed 50 characters.'
    ]);
    exit;
}

// Validate email address
if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 255
) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Please enter a valid email address.'
    ]);
    exit;
}

// Validate password length
if (
    strlen($password) < 8 ||
    strlen($password) > 72 ||
    strpos($password, "\0") !== false
) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Password must be between 8 and 72 bytes and cannot contain null characters.'
    ]);
    exit;
}

try {
    // Check whether the email already exists
    $stmt = $pdo->prepare(
        'SELECT user_id FROM users WHERE email = ?'
    );

    $stmt->execute([$email]);

    if ($stmt->fetch()) {
        http_response_code(409);
        echo json_encode([
            'error' => 'An account with this email already exists.'
        ]);
        exit;
    }

    // Securely hash the password
    // Store a password hash rather than the original password.
    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Insert the new user
    $stmt = $pdo->prepare(
        'INSERT INTO users
        (first_name, last_name, email, password_hash)
        VALUES (?, ?, ?, ?)'
    );

    $stmt->execute([
        $firstName,
        $lastName,
        $email,
        $passwordHash
    ]);

    // Return the new account details without exposing the password hash.
    http_response_code(201);

    echo json_encode([
        'message' => 'Account created successfully.',
        'user' => [
            'user_id' => (int) $pdo->lastInsertId(),
            'first_name' => $firstName,
            'last_name' => $lastName,
            'email' => $email
        ]
    ]);

} catch (PDOException $e) {
    // Handle duplicate email entries
    // Handle duplicate emails even if another request registered the email after our initial check.
    if (($e->errorInfo[1] ?? null) === 1062) {
        http_response_code(409);
        echo json_encode([
            'error' => 'An account with this email already exists.'
        ]);
        exit;
    }

    // Log technical details on the server instead of exposing them to the frontend.
    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to create account.'
    ]);
}