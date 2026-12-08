<?php
session_start();
if (!isset($_SESSION['saved_list']) || !is_array($_SESSION['saved_list'])) {
    $_SESSION['saved_list'] = [];
}
if (!isset($_SESSION['saved_csrf']) || !is_string($_SESSION['saved_csrf'])) {
    $_SESSION['saved_csrf'] = bin2hex(random_bytes(32));
}

if (!function_exists('e')) {
    function e($s) {
        return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
    }
}

$items = [];
$existingIds = [];
$error = '';
$dbError = false;

try {
    require "config.php";

    $savedIds = [];
    foreach ($_SESSION['saved_list'] as $savedId => $selected) {
        if (is_int($savedId) && $selected === true) {
            $savedIds[] = $savedId;
        }
    }

    if ($savedIds !== []) {
        $idParams = [];
        $inParts = [];
        foreach ($savedIds as $i => $id) {
            $name = ':id' . $i;
            $idParams[$name] = $id;
            $inParts[] = $name;
        }
        $sql = "SELECT id, title, content, created_at, level FROM news WHERE id IN (" . implode(', ', $inParts) . ") ORDER BY id DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($idParams);
        $items = $stmt->fetchAll();

        foreach ($items as $item) {
            $existingIds[(int) $item['id']] = true;
        }
        foreach ($_SESSION['saved_list'] as $savedId => $selected) {
            if (!isset($existingIds[$savedId])) {
                unset($_SESSION['saved_list'][$savedId]);
            }
        }
    }

    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        $token = $_POST['csrf'] ?? '';
        $action = $_POST['action'] ?? '';
        $rawId = $_POST['id'] ?? '';
        $id = false;
        if (is_string($rawId)) {
            $id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
        }
        if (!is_string($token) || !hash_equals($_SESSION['saved_csrf'], $token)) {
            http_response_code(403);
            $error = 'Форма устарела или её код неверен. Обновите страницу и попробуйте снова.';
        } elseif (!is_string($action) || $action !== 'remove') {
            http_response_code(422);
            $error = 'Неизвестная операция. Используйте кнопку под записью.';
        } elseif ($id === false) {
            http_response_code(422);
            $error = 'Номер записи должен быть целым положительным числом.';
        } elseif (!isset($existingIds[$id])) {
            http_response_code(404);
            $error = 'Такой записи больше нет. Обновите список.';
        } else {
            unset($_SESSION['saved_list'][$id]);
            $_SESSION['saved_message'] = 'Запись убрана из избранного.';
            header('Location: saved.php', true, 303);
            exit;
        }
    }
} catch (PDOException $ex) {
    http_response_code(500);
    $dbError = true;
}

$savedMessage = $_SESSION['saved_message'] ?? '';
unset($_SESSION['saved_message']);
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Избранное</title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <? include "includes/header.php" ?>
        <main class="guide" id="main">
            <h1>Избранное</h1>
            <p class="meta">В избранном записей: <?= count($items) ?></p>

            <?php if ($error !== ''): ?>
                <p class="notice" role="alert">Ошибка: <?= e($error) ?></p>
            <?php endif; ?>
            <?php if ($savedMessage !== ''): ?>
                <p class="notice" role="status"><?= e($savedMessage) ?></p>
            <?php endif; ?>
            <?php if ($dbError): ?>
                <p class="notice" role="alert">Ошибка базы данных, попробуйте позже.</p>
            <?php endif; ?>

            <?php if ($items === []): ?>
                <p>Пока здесь нет сохранённых записей.</p>
            <?php else: ?>
                <div class="grid">
                    <?php foreach ($items as $item): ?>
                        <article class="card">
                            <span class="tag"><?= e($item['level']) ?></span>
                            <h2><a href="detail.php?id=<?= e($item['id']) ?>"><?= e($item['title']) ?></a></h2>
                            <p class="meta"><time datetime="<?= e($item['created_at']) ?>"><?= e($item['created_at']) ?></time></p>
                            <p class="card-description"><?= nl2br(e($item['content'])) ?></p>
                            <a href="detail.php?id=<?= e($item['id']) ?>">Подробнее</a>
                            <form action="saved.php" method="post">
                                <input type="hidden" name="csrf" value="<?= e($_SESSION['saved_csrf']) ?>">
                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                <button type="submit" name="action" value="remove">Убрать из избранного</button>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <a class="button" href="catalog.php">Выбрать записи</a>
        </main>
        <footer>
            <!-- PHP: footer.php -->
            <p>Web-программирование · Учебный проект, 2026</p>
            <a href="README.php">План интеграции</a> · <a href="../assignments.php">Задания</a>
        </footer>
    </body>
</html>
