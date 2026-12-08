<?php
require_once __DIR__ . '/bootstrap.php';

$user = auth_require_admin();
header('Cache-Control: no-store');
?>

<?php
require "config.php";

$errors = [];
$title = "";
$content = "";
$level = "";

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
        $stmt = $pdo->prepare("INSERT INTO news (title, content, level, created_at) VALUES (:title, :content, :level, NOW())");
        $stmt->execute(["title" => $title, "content" => $content, "level" => $level]);

        header("Location: admin.php", true, 303);
        exit;
    }
}

$records = $pdo->query("SELECT * FROM news ORDER BY id ASC")->fetchAll();
?>

<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8">
        <title>Управление записями</title>
        <link rel="stylesheet" href="styles.css">
    </head>
    <body>
        <?php include "includes/header.php"; ?>
        <main id="main">
            <h1>Управление записями</h1>

            <?php if (count($errors) > 0): ?>
                <ul class="notice">
                    <?php foreach ($errors as $error): ?>
                        <li><?= htmlspecialchars($error) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>

            <form method="post" action="admin.php">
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
                        <option value="Колледж">Колледж</option>
                        <option value="Город">Город</option>
                        <option value="Регион">Регион</option>
                    </select>
                </p>
                <p><button type="submit">Сохранить запись</button></p>
            </form>

            <h2>Записи</h2>
            <table>
                <tr>
                    <th>ID</th>
                    <th>Заголовок</th>
                    <th>Действия</th>
                </tr>
                <?php foreach ($records as $record): ?>
                    <tr>
                        <td><?= $record["id"] ?></td>
                        <td><?= htmlspecialchars($record["title"]) ?></td>
                        <td>
                            <a href="edit.php?id=<?= $record["id"] ?>">Редактировать</a><br>
                            <a class="btn-delete" href="delete.php?id=<?= $record["id"] ?>">Удалить</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </table>
        </main>
        <?php include "includes/footer.php"; ?>
    </body>
</html>
