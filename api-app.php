<?php
require_once __DIR__ . '/bootstrap.php';
?>

<!doctype html>
<html lang="ru">
    <head>
        <meta name="csrf-token" content="<?= auth_e(auth_csrf()) ?>">
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Курсы без перезагрузки</title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
        <? include "includes/header.php" ?>
        <main class="guide" id="main">
            <h1>Курсы без перезагрузки</h1>
            <p id="api-status" role="status" aria-live="polite">Готово</p>
            <button id="load-btn">Загрузить записи</button>
            <div id="api-list"></div>

            <h2>Добавить запись</h2>
            <form class="form" id="add-form">
                <label>Название<input name="title" required minlength="3" maxlength="120" /></label>
                <label>Описание<textarea name="content" required minlength="20" maxlength="3000"></textarea></label>
                <label>Уровень<select name="level">
                    <option>Колледж</option>
                    <option>Город</option>
                    <option>Регион</option>
                </select></label>
                <button>Добавить</button>
            </form>
        </main>
        <footer>
            <? include "includes/footer.php" ?>
        </footer>
        <script src="api-app.js"></script>
    </body>
</html>
