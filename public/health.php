<?php
require_once __DIR__ . '/../src/bootstrap.php';
try { db()->query('SELECT 1'); http_response_code(200); header('Content-Type: application/json'); echo json_encode(['status'=>'ok','database'=>'connected']); }
catch (Throwable $e) { http_response_code(503); header('Content-Type: application/json'); echo json_encode(['status'=>'degraded','database'=>'unavailable']); }
