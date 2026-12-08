<!doctype php>
<php lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Контакты</title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
       <? include "includes/header.php" ?>
        <main class="guide" id="main">
            <h1>Контакты</h1>
            <!-- PHP: contacts из БД -->
            <div class="grid">
                <section>
                    <h2>Команда проекта</h2>
                    <p><a href="mailto:team@example.test">team@example.test</a></p>
                    <p>Учебный корпус, кабинет 205</p>
                </section>
                <section>
                    <h2>Часы работы</h2>
                    <p>Понедельник — пятница<br />09:00–16:00</p>
                    <p>Контакты вымышлены.</p>
                </section>
            </div>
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
