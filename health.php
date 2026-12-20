<?php
header('Content-Type: application/json; charset=utf-8');
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/lib/table.php';
echo json_encode(['ok' => true, 'php' => PHP_VERSION, 'database' => 'sqlite', 'storage_writable' => is_writable(dirname(getenv('SQLITE_PATH') ?: __DIR__ . '/storage/chat.sqlite'))], JSON_UNESCAPED_UNICODE);
