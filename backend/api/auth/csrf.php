<?php
header('Content-Type: application/json');
header('Cache-Control: no-store');
require_once __DIR__ . '/../../helpers/request.php';
requireMethod('GET');
rejectCrossSiteRequest();
require_once __DIR__ . '/../../helpers/csrf.php';
echo json_encode(['csrf_token' => csrfToken()]);
