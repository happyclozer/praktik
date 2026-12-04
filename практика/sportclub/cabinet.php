<?php
// ПРИНУДИТЕЛЬНЫЙ ВЫВОД ОШИБОК
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require __DIR__ . '/config/db.php';

$mode = $_GET['mode'] ?? 'login'; 
$error = '';
$success = '';

// 1. ВЫХОД
if (isset($_GET['action']) && $_GET['action'] === 'logout') {
    session_destroy();
    header('Location: cabinet.php');
    exit;
}

// 2. РЕГИСТРАЦИЯ
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['register'])) {
    $name = trim($_POST['full_name']);
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    if ($name && filter_var($email, FILTER_VALIDATE_EMAIL) && strlen($pass) >= 6) {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $error = 'Этот email уже занят';
        } else {
            $hash = password_hash($pass, PASSWORD_DEFAULT);
            $pdo->prepare("INSERT INTO users (full_name, email, password_hash) VALUES (?,?,?)")
                ->execute([$name, $email, $hash]);
            $success = 'Аккаунт создан! Теперь войдите.';
            $mode = 'login';
        }
    } else {
        $error = 'Заполните все поля (пароль от 6 символов)';
    }
}

// 3. ВХОД
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['login'])) {
    $email = trim($_POST['email']);
    $pass = $_POST['password'];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($pass, $user['password_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['full_name'] = $user['full_name'];
        $_SESSION['role'] = $user['role'];
        header('Location: cabinet.php');
        exit;
    } else {
        $error = 'Неверный email или пароль';
    }
}

$isAuth = !empty($_SESSION['user_id']);

$apps = [];
if ($isAuth) {
    $stmt = $pdo->prepare("SELECT a.*, s.name AS section FROM applications a JOIN sections s ON s.id = a.section_id WHERE a.user_id = ? ORDER BY a.created_at DESC");
    $stmt->execute([$_SESSION['user_id']]);
    $apps = $stmt->fetchAll();
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Личный кабинет | СпортКлуб</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header" style="position: relative;">
        <div class="container">
            <div class="header__inner">
                <a href="index.php" class="logo">
                    <span class="logo__icon">🏆</span>
                    <span class="logo__text">Спорт<span>Клуб</span></span>
                </a>
                <nav class="nav">
                    <ul class="nav__list">
                        <li><a href="index.php" class="nav__link">Главная</a></li>
                        <li><a href="cabinet.php" class="nav__link active">Личный кабинет</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container" style="padding:120px 20px 60px; min-height: 80vh;">
        
        <?php if ($isAuth): ?>
            <div style="max-width: 800px; margin: 0 auto;">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
                    <h2 class="section-title" style="margin: 0; font-size: 32px;">Привет, <?= htmlspecialchars($_SESSION['full_name']) ?>!</h2>
                    <a href="cabinet.php?action=logout" class="btn btn--outline" style="padding: 10px 20px; font-size: 14px;">Выйти</a>
                </div>
                
                <h3 style="margin-bottom: 20px;">Мои заявки на занятия</h3>
                
                <?php if (empty($apps)): ?>
                    <div class="contact-form" style="text-align: center; padding: 40px;">
                        <p style="color: var(--gray); margin-bottom: 20px;">У вас пока нет активных заявок.</p>
                        <a href="index.php#apply" class="btn btn--primary">Записаться на занятие</a>
                    </div>
                <?php else: ?>
                    <table class="schedule-table">
                        <thead>
                            <tr><th>Секция</th><th>Телефон</th><th>Статус</th><th>Дата</th></tr>
                        </thead>
                        <tbody>
                            <?php foreach ($apps as $app): ?>
                            <tr>
                                <td><?= htmlspecialchars($app['section']) ?></td>
                                <td><?= htmlspecialchars($app['phone']) ?></td>
                                <td>
                                    <?php if ($app['status'] === 'new'): ?>
                                        <span style="color: #f59e0b;">На рассмотрении</span>
                                    <?php elseif ($app['status'] === 'approved'): ?>
                                        <span style="color: #10b981;">Одобрено</span>
                                    <?php else: ?>
                                        <span style="color: #ef4444;">Отклонено</span>
                                    <?php endif; ?>
                                </td>
                                <td><?= date('d.m.Y', strtotime($app['created_at'])) ?></td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

        <?php else: ?>
            <div class="contact-form" style="max-width: 500px; margin: 0 auto;">
                <?php if ($error): ?>
                    <div style="background: #fee2e2; color: #b91c1c; padding: 15px; border-radius: 10px; margin-bottom: 20px; font-weight: 500;">
                        <?= $error ?>
                    </div>
                <?php endif; ?>
                <?php if ($success): ?>
                    <div style="background: #d1fae5; color: #065f46; padding: 15px; border-radius: 10px; margin-bottom: 20px; font-weight: 500;">
                        <?= $success ?>
                    </div>
                <?php endif; ?>

                <?php if ($mode === 'login'): ?>
                    <h3 style="text-align:center; margin-bottom: 30px;">Вход в кабинет</h3>
                    <form action="cabinet.php" method="POST">
                        <input type="hidden" name="login" value="1">
                        <div class="form-group"><input type="email" name="email" placeholder="Email" required></div>
                        <div class="form-group"><input type="password" name="password" placeholder="Пароль" required></div>
                        <button type="submit" class="btn btn--primary btn--block">Войти</button>
                    </form>
                    <p style="text-align:center; margin-top: 20px; color: var(--gray);">
                        Нет аккаунта? <a href="cabinet.php?mode=register" style="color: var(--primary);">Зарегистрироваться</a>
                    </p>

                <?php else: ?>
                    <h3 style="text-align:center; margin-bottom: 30px;">Регистрация</h3>
                    <form action="cabinet.php?mode=register" method="POST">
                        <input type="hidden" name="register" value="1">
                        <div class="form-group"><input type="text" name="full_name" placeholder="Ваше ФИО" required></div>
                        <div class="form-group"><input type="email" name="email" placeholder="Email" required></div>
                        <div class="form-group"><input type="password" name="password" placeholder="Пароль (мин. 6 симв.)" required></div>
                        <button type="submit" class="btn btn--primary btn--block">Создать аккаунт</button>
                    </form>
                    <p style="text-align:center; margin-top: 20px; color: var(--gray);">
                        Уже есть аккаунт? <a href="cabinet.php" style="color: var(--primary);">Войти</a>
                    </p>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </main>
</body>
</html>