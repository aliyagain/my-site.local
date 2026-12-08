<?php
require "config.php";

$id = (int)($_GET["id"] ?? 0);

if ($id == 0) {
    header("Location: admin.php");
    exit;
}

$stmt = $pdo->prepare("SELECT * FROM news WHERE id = :id");
$stmt->execute(["id" => $id]);
$record = $stmt->fetch();

if (!$record) {
    $notFound = true;
} else {
    $notFound = false;
}

if (!$notFound && $_SERVER["REQUEST_METHOD"] == "POST") {
    $stmt = $pdo->prepare("DELETE FROM news WHERE id = :id");
    $stmt->execute(["id" => $id]);

    header("Location: admin.php", true, 303);
    exit;
}
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <title>Удаление записи</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <?php include "includes/header.php"; ?>
        <main id="main">
            <h1>Удаление записи</h1>

            <?php if ($notFound): ?>
                <p>Запись с таким id не найдена. Возможно, она уже удалена.</p>
                <p><a href="admin.php">Вернуться к списку</a></p>
            <?php else: ?>
                <p>Вы действительно хотите удалить запись «<?= htmlspecialchars($record["title"]) ?>»?</p>

                <form method="post" action="delete.php?id=<?= $id ?>">
                    <input type="hidden" name="id" value="<?= $id ?>">
                    <p><button type="submit">Да, удалить</button></p>
                </form>
                <p><a href="admin.php">Отмена</a></p>
            <?php endif; ?>
        </main>
        <?php include "includes/footer.php"; ?>
    </body>
</html>
