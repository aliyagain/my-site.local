<?php
require "config.php";

function e(string $value): string {
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$rawId = $_GET['id'] ?? null;

if (!is_string($rawId) || $rawId === '' || !ctype_digit($rawId)) {
    http_response_code(400);
    exit('Некорректный идентификатор записи');
}

$id = (int)$rawId;

$stmt = $pdo->prepare("SELECT id, title, content, level, created_at FROM news WHERE id = :id");
$stmt->execute([':id' => $id]);
$item = $stmt->fetch(PDO::FETCH_ASSOC);

if ($item === false) {
    http_response_code(404);
    exit('Запись не найдена');
}
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title><?= e($item['title']) ?></title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <?php include "includes/header.php" ?>
        <main class="guide" id="main">
            <h1><?= e($item['title']) ?></h1>
            <p>Уровень: <?= e($item['level']) ?></p>
            <p><?= nl2br(e($item['content'])) ?></p>
            <p><?= e($item['created_at']) ?></p>
            <p><a href="catalog.php">К списку новостей</a></p>
        </main>
        <?php include 'includes/footer.php'; ?>
    </body>
</html>

