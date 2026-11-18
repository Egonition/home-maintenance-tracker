<?php

header('Content-Type: application/json');

require_once __DIR__ . '/../../config/database.php';

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        'error' => 'Method not allowed.'
    ]);
    exit;
}

// Read the JSON request body
$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Invalid request data.'
    ]);
    exit;
}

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
if (strlen($password) < 8 || strlen($password) > 72) {
    http_response_code(400);
    echo json_encode([
        'error' => 'Password must be between 8 and 72 bytes.'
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
    if (($e->errorInfo[1] ?? null) === 1062) {
        http_response_code(409);
        echo json_encode([
            'error' => 'An account with this email already exists.'
        ]);
        exit;
    }

    error_log($e->getMessage());

    http_response_code(500);

    echo json_encode([
        'error' => 'Unable to create account.'
    ]);
}