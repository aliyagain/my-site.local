<?php
require_once __DIR__ . '/bootstrap.php';

if (auth_user() !== null) {
    header('Location: profile.php', true, 303);
    exit;
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    auth_check_post();

    $email = strtolower(trim(auth_field($_POST, 'email')));
    $password = auth_field($_POST, 'password');

    if (strlen($email) <= 191 && filter_var($email, FILTER_VALIDATE_EMAIL)
        && strlen($password) >= 12 && strlen($password) <= 72) {
        $stmt = $pdo->prepare('SELECT id, password_hash FROM users WHERE email = ?');
        $stmt->execute([$email]);
        $user = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($user && password_verify($password, $user['password_hash'])) {
            session_regenerate_id(true);
            $_SESSION['user_id'] = (int) $user['id'];
            $_SESSION['auth_csrf'] = bin2hex(random_bytes(32));
            header('Location: profile.php', true, 303);
            exit;
        }
    }

    $error = 'Неверный email или пароль.';
}
?>
<!doctype php>
<php lang="ru">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1" />
        <title>Вход</title>
        <link rel="stylesheet" href="styles.css" />
    </head>
    <body>
        <a class="skip" href="#main">К содержимому</a>
       <? include "includes/header.php" ?>
        <main class="guide" id="main">
            <h1>Вход</h1>
            <?php if ($error !== ''): ?>
                <p class="notice" role="alert">Ошибка: <?= auth_e($error) ?></p>
            <?php endif; ?>
            <form class="form" action="login.php" method="post">
                <input type="hidden" name="csrf" value="<?= auth_e(auth_csrf()) ?>">
                <label
                    >Email<input
                        type="email"
                        name="email"
                        required
                        autocomplete="username" /></label
                ><label
                    >Пароль<input
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password" /></label
                ><button>Войти</button>
            </form>
            <p><a href="register.php">Создать учётную запись</a></p>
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
