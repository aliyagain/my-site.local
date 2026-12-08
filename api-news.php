<?php
require_once __DIR__ . '/bootstrap.php';

header("Content-Type: application/json; charset=utf-8");


$method = $_SERVER["REQUEST_METHOD"];

if ($method === "GET") {
    $records = $pdo->query("SELECT * FROM news ORDER BY id")->fetchAll();
    echo json_encode(["success" => true, "records" => $records], JSON_UNESCAPED_UNICODE);

} elseif ($method === "POST") {
    $data = json_decode(file_get_contents("php://input"), true);
    $title = trim($data["title"] ?? "");
    $content = trim($data["content"] ?? "");
    $level = trim($data["level"] ?? "");

    if ($title === "") {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Заголовок пуст"], JSON_UNESCAPED_UNICODE);
    } else {
        $stmt = $pdo->prepare("INSERT INTO news (title, content, level) VALUES (?, ?, ?)");
        $stmt->execute([$title, $content, $level]);
        echo json_encode(["success" => true, "id" => (int)$pdo->lastInsertId()], JSON_UNESCAPED_UNICODE);
    }

} elseif ($method === "DELETE") {
    $id = (int)($_GET["id"] ?? 0);
    if ($id === 0) {
        http_response_code(400);
        echo json_encode(["success" => false, "error" => "Нет id"], JSON_UNESCAPED_UNICODE);
    } else {
        $stmt = $pdo->prepare("DELETE FROM news WHERE id = ?");
        $stmt->execute([$id]);
        echo json_encode(["success" => true, "deleted" => $stmt->rowCount()], JSON_UNESCAPED_UNICODE);
    }

} else {
    http_response_code(405);
    echo json_encode(["success" => false, "error" => "Метод не поддерживается"], JSON_UNESCAPED_UNICODE);
}
