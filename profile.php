<?php
require_once __DIR__ . '/bootstrap.php';

$user = auth_require_user();
header('Cache-Control: no-store');
?>
<!doctype php>
<php lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Личный профиль</title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
       <? include "includes/header.php" ?>
        <main class="guide" id="main">
            <h1>Личный профиль</h1>
            <p class="meta">Пример отображения после входа.</p>
            <?php $roleName = $user['role'] === 'admin' ? 'Администратор' : 'Пользователь'; ?>
            <dl>
                <dt>Имя</dt>
                <dd><?= auth_e($user['name']) ?></dd>
                <dt>Email</dt>
                <dd><?= auth_e($user['email']) ?></dd>
                <dt>Роль</dt>
                <dd><?= auth_e($roleName) ?></dd>
            </dl>
            <p><a href="saved.php">Избранное</a></p>
            <form action="logout.php" method="post">
                <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>"><button>Выйти</button>
            </form>
            <p class="notice">
                Учебный php-макет. Поиск, сохранение, вход и изменение записей появятся после
                интеграции PHP. <a href="README.php">Инструкция</a>.
            </p>
        </main>
        <footer>
            <!-- PHP: footer.php -->
            <p>Web-программирование · Учебный проект, 2026</p>
            <a href="README.php">План интеграции</a> · <a href="../assignments.php">Задания</a>
        </footer>
    </body>
</php>
