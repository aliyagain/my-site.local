<?php require "config.php";
$latest = $pdo->query("SELECT * FROM news ORDER BY created_at DESC LIMIT 3")->fetchAll(PDO::FETCH_ASSOC);
?>
<!doctype html>
<html lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Учиться небольшими шагами</title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <?php include "includes/header.php" ?>
        <main class="guide" id="main">
            <section class="hero">
                <h1>Учиться небольшими шагами</h1>
                <p>Практические курсы с понятной целью каждого занятия.</p>
                <a class="button" href="catalog.php">Открыть каталог</a>
            </section>
            <h2>Последние обновления</h2>
            <div class="grid">
                <article class="card">
                    <span class="tag">Начальный</span>
                    <h2><a href="detail.php?id=1">Первые страницы на php</a></h2>
                    <p class="meta"><time datetime="2026-10-14">14 октября 2026</time></p>
                    <p>
                        Научимся создавать простые страницы с текстом, ссылками и формами. Итог —
                        личный учебный проект.
                    </p>
                    <a href="detail.php?id=1">Подробнее</a>
                </article>
                <article class="card">
                    <span class="tag">Средний</span>
                    <h2><a href="detail.php?id=2">Работа с CSS</a></h2>
                    <p class="meta"><time datetime="2026-10-13">13 октября 2026</time></p>
                    <p>
                        Практические занятия с короткими заданиями. После каждого шага проверяем,
                        что получилось.
                    </p>
                    <a href="detail.php?id=2">Подробнее</a>
                </article>
                <article class="card">
                    <span class="tag">Продвинутый</span>
                    <h2><a href="detail.php?id=3">Основы PHP</a></h2>
                    <p class="meta"><time datetime="2026-10-12">12 октября 2026</time></p>
                    <p>
                        Разберём основы технологии и применим их в небольшом самостоятельном
                        проекте.
                    </p>
                    <a href="detail.php?id=3">Подробнее</a>
                </article>
            </div>
            <h2>О проекте</h2>
            <p>Новый навык — небольшой учебный сайт. Все имена и записи вымышлены.</p>
            <p class="notice">
                Учебный php-макет. Поиск, сохранение, вход и изменение записей появятся после
                интеграции PHP. <a href="README.php">Инструкция</a>.
            </p>
        </main>

        <section class="more-news">
            
<h2>Ещё записи</h2>
<ol class="news-list">
    <?php foreach ($latest as $item): ?>
        <li>
            <?= htmlspecialchars($item["title"]) ?> — Уровень: <?= htmlspecialchars($item["level"]) ?>
        </li>
    <?php endforeach; ?>
</ol>




        </section>

        <?php include 'includes/footer.php'; ?>
    </body>
</html>


