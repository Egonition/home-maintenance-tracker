<?php

// Provide the frontend with the current session security token.
// Return JSON to the frontend and prevent caching of the response.
header('Content-Type: application/json');
header('Cache-Control: no-store');
require_once __DIR__ . '/../../helpers/request.php';
requireMethod('GET');
// Reject requests identified by the browser as coming from another site.
rejectCrossSiteRequest();
require_once __DIR__ . '/../../helpers/csrf.php';
// Return the token so the frontend can include it in POST requests.
echo json_encode(['csrf_token' => csrfToken()]);
