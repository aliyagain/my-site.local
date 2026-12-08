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

$q = (isset($_GET['q']) && is_string($_GET['q'])) ? trim($_GET['q']) : '';
$level = (isset($_GET['level']) && is_string($_GET['level'])) ? $_GET['level'] : '';
$date = (isset($_GET['date']) && is_string($_GET['date'])) ? $_GET['date'] : '';
$sort = (isset($_GET['sort']) && is_string($_GET['sort'])) ? $_GET['sort'] : '';
$rawPage = (isset($_GET['page']) && is_string($_GET['page'])) ? $_GET['page'] : '1';

$sortMap = [
    'new'   => 'created_at DESC, id DESC',
    'old'   => 'created_at ASC, id ASC',
    'title' => 'title ASC, id ASC',
];

$errors = [];
if (isset($_GET['q']) && !is_string($_GET['q'])) {
    $errors[] = 'Параметр q передан неверно';
} elseif (mb_strlen($q, 'UTF-8') > 100) {
    $errors[] = 'Строка поиска длиннее 100 символов';
}
if (isset($_GET['level']) && !is_string($_GET['level'])) {
    $errors[] = 'Параметр level передан неверно';
}
if (isset($_GET['date']) && !is_string($_GET['date'])) {
    $errors[] = 'Параметр date передан неверно';
} elseif ($date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
    $errors[] = 'Неверная дата';
}
if (isset($_GET['sort']) && !is_string($_GET['sort'])) {
    $errors[] = 'Параметр sort передан неверно';
} elseif ($sort !== '' && !isset($sortMap[$sort])) {
    $errors[] = 'Неизвестная сортировка';
}

$requestedPage = is_string($rawPage) ? filter_var($rawPage, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]) : false;
if ($requestedPage === false) {
    http_response_code(400);
    exit('Номер страницы должен быть положительным целым числом.');
}

$perPage = 6;

$items = [];
$levels = [];
$dbError = false;
$total = 0;
$totalPages = 1;
$page = 1;
$error = '';

if ($errors === []) {
    try {
        require "config.php";
        $sql = "SELECT id, title, content, created_at, level FROM news WHERE 1=1";
        $countSql = "SELECT COUNT(*) FROM news WHERE 1=1";
        $params = [];
        if ($q !== '') {
            $sql .= " AND title LIKE :q";
            $countSql .= " AND title LIKE :q";
            $params[':q'] = '%' . $q . '%';
        }
        if ($level !== '') {
            $sql .= " AND level = :level";
            $countSql .= " AND level = :level";
            $params[':level'] = $level;
        }
        if ($date !== '') {
            $sql .= " AND created_at = :date";
            $countSql .= " AND created_at = :date";
            $params[':date'] = $date;
        }

        $countStmt = $pdo->prepare($countSql);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $totalPages = max(1, (int) ceil($total / $perPage));
        $page = min($requestedPage, $totalPages);
        $offset = ($page - 1) * $perPage;

        $orderBy = $sortMap[$sort] ?? 'id ASC';
        $sql .= " ORDER BY " . $orderBy . " LIMIT :limit OFFSET :offset";
        $stmt = $pdo->prepare($sql);
        if ($q !== '') {
            $stmt->bindValue(':q', '%' . $q . '%', PDO::PARAM_STR);
        }
        if ($level !== '') {
            $stmt->bindValue(':level', $level, PDO::PARAM_STR);
        }
        if ($date !== '') {
            $stmt->bindValue(':date', $date, PDO::PARAM_STR);
        }
        $stmt->bindValue(':limit', $perPage, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();
        $items = $stmt->fetchAll();

        foreach ($items as $item) {
            $lv = (string)$item['level'];
            if ($lv !== '' && !in_array($lv, $levels, true)) $levels[] = $lv;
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
            } elseif (!is_string($action) || ($action !== 'add' && $action !== 'remove')) {
                http_response_code(422);
                $error = 'Неизвестная операция. Используйте кнопки под записью.';
            } elseif ($id === false) {
                http_response_code(422);
                $error = 'Номер записи должен быть целым положительным числом.';
            } else {
                $checkStmt = $pdo->prepare("SELECT COUNT(*) FROM news WHERE id = :id");
                $checkStmt->bindValue(':id', $id, PDO::PARAM_INT);
                $checkStmt->execute();
                if ((int) $checkStmt->fetchColumn() === 0) {
                    http_response_code(404);
                    $error = 'Такой записи больше нет. Обновите список.';
                } else {
                    if ($action === 'add') {
                        $_SESSION['saved_list'][$id] = true;
                        $_SESSION['saved_message'] = 'Запись добавлена в избранное.';
                    } else {
                        unset($_SESSION['saved_list'][$id]);
                        $_SESSION['saved_message'] = 'Запись убрана из избранного.';
                    }
                    header('Location: catalog.php', true, 303);
                    exit;
                }
            }
        }
    } catch (PDOException $ex) {
        http_response_code(500);
        $dbError = true;
    }
} else {
    http_response_code(400);
}

$savedCount = count($_SESSION['saved_list']);
$savedMessage = $_SESSION['saved_message'] ?? '';
unset($_SESSION['saved_message']);
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Курсы</title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <? include "includes/header.php" ?>
        <main class="guide" id="main">
            <h1>Курсы</h1>
            <p class="meta">В избранном записей: <?= $savedCount ?> · <a href="saved.php">Открыть избранное</a></p>
            <form class="filters" action="catalog.php" method="get">
                <label>Поиск<input type="search" name="q" maxlength="100" placeholder="Название записи" value="<?= e($q) ?>" /></label>
                <label>Уровень<select name="level">
                    <option value="">Любой</option>
                    <?php foreach ($levels as $lv): ?>
                        <option value="<?= e($lv) ?>" <?= $level === $lv ? 'selected' : '' ?>><?= e($lv) ?></option>
                    <?php endforeach; ?>
                </select></label>
                <label>Дата<input type="date" name="date" value="<?= e($date) ?>" /></label>
                <label>Сортировка<select name="sort">
                    <option value="">По умолчанию</option>
                    <option value="new" <?= $sort === 'new' ? 'selected' : '' ?>>Сначала новые</option>
                    <option value="old" <?= $sort === 'old' ? 'selected' : '' ?>>Сначала старые</option>
                    <option value="title" <?= $sort === 'title' ? 'selected' : '' ?>>По названию</option>
                </select></label>
                <button>Найти</button>
            </form>
            <p class="meta" id="search-note">Поиск и фильтр работают на сервере.</p>

            <?php if ($error !== ''): ?>
                <p class="notice" role="alert">Ошибка: <?= e($error) ?></p>
            <?php endif; ?>
            <?php if ($savedMessage !== ''): ?>
                <p class="notice" role="status"><?= e($savedMessage) ?></p>
            <?php endif; ?>

            <?php if ($errors !== []): ?>
                <p class="notice" role="alert">Ошибка: <?= e(implode('; ', $errors)) ?></p>
            <?php elseif ($dbError): ?>
                <p class="notice" role="alert">Ошибка базы данных, попробуйте позже.</p>
            <?php elseif ($total === 0): ?>
                <p class="notice">Ничего не найдено. Попробуйте изменить условия.</p>
            <?php else: ?>
                <p class="meta" id="counter">Найдено курсов: <?= $total ?></p>
                <div class="grid">
                    <?php foreach ($items as $item): ?>
                        <?php $isSaved = isset($_SESSION['saved_list'][(int) $item['id']]); ?>
                        <article class="card">
                            <span class="tag"><?= e($item['level']) ?></span>
                            <h2><a href="detail.php?id=<?= e($item['id']) ?>"><?= e($item['title']) ?></a></h2>
                            <p class="meta"><time datetime="<?= e($item['created_at']) ?>"><?= e($item['created_at']) ?></time></p>
                            <p class="card-description"><?= nl2br(e($item['content'])) ?></p>
                            <?php if ($isSaved): ?>
                                <p class="meta"><strong>В избранном</strong></p>
                            <?php endif; ?>
                            <a href="detail.php?id=<?= e($item['id']) ?>">Подробнее</a>
                            <form action="catalog.php" method="post">
                                <input type="hidden" name="csrf" value="<?= e($_SESSION['saved_csrf']) ?>">
                                <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                                <button type="submit" name="action" value="add">В избранное</button>
                                <button type="submit" name="action" value="remove">Убрать</button>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <p><button type="button" id="toggleBtn">Скрыть описания</button></p>

            <nav aria-label="Пагинация">
                <?php if ($page > 1): ?>
                    <a href="catalog.php?<?= e(http_build_query(['q' => $q, 'level' => $level, 'date' => $date, 'sort' => $sort, 'page' => $page - 1])) ?>">← Назад</a>
                <?php endif; ?>
                <span aria-current="page">Страница <?= $page ?> из <?= $totalPages ?></span>
                <?php if ($page < $totalPages): ?>
                    <a href="catalog.php?<?= e(http_build_query(['q' => $q, 'level' => $level, 'date' => $date, 'sort' => $sort, 'page' => $page + 1])) ?>">Вперёд →</a>
                <?php endif; ?>
            </nav>
        </main>
        <footer>
            <p>Web-программирование · Учебный проект, 2026</p>
            <a href="README.php">План интеграции</a> · <a href="../assignments.php">Задания</a>
        </footer>
        <script src="catalog.js"></script>
    </body>
</html>
