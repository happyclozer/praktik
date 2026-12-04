<?php 
session_start(); 
if (empty($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
require __DIR__ . '/config/db.php';

// Получаем заявки пользователя
$stmt = $pdo->prepare("SELECT a.*, s.name AS section FROM applications a JOIN sections s ON s.id = a.section_id WHERE a.user_id = ? ORDER BY a.created_at DESC");
$stmt->execute([$_SESSION['user_id']]);
$apps = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Личный кабинет | СпортКлуб</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header"><div class="container"><div class="header__inner">
        <a href="index.php" class="logo"><span class="logo__icon">🏆</span><span class="logo__text">Спорт<span>Клуб</span></span></a>
        <nav class="nav"><ul class="nav__list">
            <li><a href="index.php" class="nav__link">Главная</a></li>
            <li><a href="profile.php" class="nav__link active">Личный кабинет</a></li>
            <li><a href="api/logout.php" class="nav__link">Выйти</a></li>
        </ul></nav>
    </div></div></header>

    <main class="container" style="padding:120px 20px 60px; min-height: 80vh;">
        <h2 class="section-title">Привет, <?= htmlspecialchars($_SESSION['full_name']) ?>!</h2>
        
        <h3 style="margin-top: 40px; margin-bottom: 20px;">Мои заявки на занятия</h3>
        
        <?php if (empty($apps)): ?>
            <p style="color: var(--gray);">У вас пока нет заявок. <a href="index.php#apply" style="color: var(--primary);">Записаться на занятие</a></p>
        <?php else: ?>
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Секция</th>
                        <th>Телефон</th>
                        <th>Статус</th>
                        <th>Дата</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($apps as $app): ?>
                    <tr>
                        <td><?= htmlspecialchars($app['section']) ?></td>
                        <td><?= htmlspecialchars($app['phone']) ?></td>
                        <td>
                            <?php if ($app['status'] === 'new'): ?>
                                <span style="color: orange;">На рассмотрении</span>
                            <?php elseif ($app['status'] === 'approved'): ?>
                                <span style="color: green;">Одобрено</span>
                            <?php else: ?>
                                <span style="color: red;">Отклонено</span>
                            <?php endif; ?>
                        </td>
                        <td><?= date('d.m.Y H:i', strtotime($app['created_at'])) ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </main>
</body>
</html>