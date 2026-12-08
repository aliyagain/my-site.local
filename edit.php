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
    header("Location: admin.php");
    exit;
}

$errors = [];
$title = $record["title"];
$content = $record["content"];
$level = $record["level"];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $title = trim($_POST["title"]);
    $content = trim($_POST["content"]);
    $level = $_POST["level"];

    if ($title == "") {
        $errors[] = "Введите заголовок";
    }
    if ($content == "") {
        $errors[] = "Введите текст записи";
    }
    if ($level != "Колледж" && $level != "Город" && $level != "Регион") {
        $errors[] = "Выберите уровень";
    }

    if (count($errors) == 0) {
        $stmt = $pdo->prepare("UPDATE news SET title = :title, content = :content, level = :level WHERE id = :id");
        $stmt->execute(["title" => $title, "content" => $content, "level" => $level, "id" => $id]);

        header("Location: admin.php", true, 303);
        exit;
    }
}
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <title>Редактирование записи</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <?php include "includes/header.php"; ?>
        <main id="main">
            <h1>Редактирование записи</h1>

            <?php if (count($errors) > 0): ?>
                <ul class="notice">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" action="edit.php?id=<?= $id ?>">
                <p>
                    <label for="title">Заголовок</label><br>
                    <input id="title" name="title" value="<?= htmlspecialchars($title) ?>">
                </p>
                <p>
                    <label for="content">Текст</label><br>
                    <textarea id="content" name="content" rows="5"><?= htmlspecialchars($content) ?></textarea>
                </p>
                <p>
                    <label for="level">Уровень</label><br>
                    <select id="level" name="level">
                        <option value="">— выберите —</option>
                        <option value="Колледж" <?= $level == "Колледж" ? "selected" : "" ?>>Колледж</option>
                        <option value="Город" <?= $level == "Город" ? "selected" : "" ?>>Город</option>
                        <option value="Регион" <?= $level == "Регион" ? "selected" : "" ?>>Регион</option>
                    </select>
                </p>
                <p><button type="submit">Сохранить изменения</button></p>
            </form>
        </main>
        <?php include "includes/footer.php"; ?>
    </body>
</html>
