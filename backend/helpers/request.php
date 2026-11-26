<?php

// Provide shared checks and error responses for API endpoints.

// Send a JSON error with the correct HTTP status and stop processing.
function requestError(int $status, string $message): void
{
    http_response_code($status);
    header('Content-Type: application/json');
    header('Cache-Control: no-store');

    echo json_encode([
        'error' => $message
    ]);

    exit;
}

// Only allow the HTTP method expected by the endpoint.
function requireMethod(string $method): void
{
    if ($_SERVER['REQUEST_METHOD'] !== $method) {
        header('Allow: ' . $method);

        requestError(405, 'Method not allowed.');
    }
}

// Reject requests explicitly marked by the browser as coming from another site.
function rejectCrossSiteRequest(): void
{
    $fetchSite = $_SERVER['HTTP_SEC_FETCH_SITE'] ?? '';

    if ($fetchSite === 'cross-site') {
        requestError(403, 'Cross-site request not allowed.');
    }
}

// Read the request body and reject unsupported content types or invalid JSON.
function readJsonRequest(): array
{
    // Ignore optional content type parameters when checking for JSON.
    $contentType = strtolower(
        trim(explode(';', $_SERVER['CONTENT_TYPE'] ?? '')[0])
    );

    if ($contentType !== 'application/json') {
        requestError(
            415,
            'Content type must be application/json.'
        );
    }

    // Convert the JSON body into a PHP value before validating it.
    $data = json_decode(
        file_get_contents('php://input'),
        true
    );

    if (
        json_last_error() !== JSON_ERROR_NONE ||
        !is_array($data)
    ) {
        requestError(400, 'Invalid request data.');
    }

    return $data;
}