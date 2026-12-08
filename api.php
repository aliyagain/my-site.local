<?php
include 'data/info.php';

header('Content-Type: application/json; charset=utf-8');

if (!isset($my_array) || !is_array($my_array)) {
    http_response_code(500);
    echo json_encode(
        ['status' => 'error', 'message' => 'Не удалось загрузить данные'],
        JSON_UNESCAPED_UNICODE
    );
    exit;
}

http_response_code(200);
echo json_encode(
    [
        'status' => 'ok',
        'count'  => count($my_array),
        'data'   => $my_array,
    ],
    JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
);
