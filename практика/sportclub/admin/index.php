<?php
session_start();
// Проверка, что зашел админ
if (empty($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    echo '<div style="padding:40px; font-family:sans-serif; text-align:center;">
            <h2>Доступ только для администратора</h2>
            <p><a href="../cabinet.php">Войти как админ</a> | <a href="../index.php">На главную</a></p>
          </div>';
    exit;
}

require __DIR__ . '/../config/db.php';

// Обработка смены статуса заявки
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $appId = (int)$_POST['app_id'];
    $newStatus = $_POST['status']; // 'approved' или 'rejected'
    $stmt = $pdo->prepare("UPDATE applications SET status = ? WHERE id = ?");
    $stmt->execute([$newStatus, $appId]);
    header('Location: index.php');
    exit;
}

// Получаем данные
$apps = $pdo->query("SELECT a.*, u.full_name, u.email, s.name AS section FROM applications a JOIN users u ON u.id=a.user_id JOIN sections s ON s.id=a.section_id ORDER BY a.created_at DESC")->fetchAll();
$feedback = $pdo->query("SELECT * FROM feedback ORDER BY created_at DESC")->fetchAll();
$products = $pdo->query("SELECT p.*, c.name AS cat FROM products p LEFT JOIN categories c ON c.id=p.category_id")->fetchAll();
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Панель администратора | СпортКлуб</title>
    <link rel="stylesheet" href="../style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        .admin-table { width: 100%; border-collapse: collapse; margin-bottom: 40px; background: #fff; box-shadow: var(--shadow-sm); border-radius: 10px; overflow: hidden; }
        .admin-table th { background: var(--gradient); color: white; padding: 15px; text-align: left; }
        .admin-table td { padding: 15px; border-bottom: 1px solid #eee; }
        .badge { padding: 5px 10px; border-radius: 20px; font-size: 12px; font-weight: bold; }
        .badge-new { background: #fef3c7; color: #d97706; }
        .badge-approved { background: #d1fae5; color: #059669; }
        .badge-rejected { background: #fee2e2; color: #dc2626; }
        .btn-sm { padding: 5px 10px; font-size: 12px; border-radius: 5px; border: none; cursor: pointer; color: white; }
        .btn-approve { background: #10b981; }
        .btn-reject { background: #ef4444; }
    </style>
</head>
<body style="background: var(--light);">

    <header class="header" style="position: relative;">
        <div class="container">
            <div class="header__inner">
                <a href="../index.php" class="logo">
                    <span class="logo__icon">🏆</span>
                    <span class="logo__text">Спорт<span>Клуб</span> ADMIN</span>
                </a>
                <div class="header__actions">
                    <a href="../index.php" class="btn btn--outline" style="padding: 10px 20px; font-size: 14px;">На сайт</a>
                    <a href="../api/logout.php" class="btn btn--primary" style="padding: 10px 20px; font-size: 14px; margin-left: 10px;">Выйти</a>
                </div>
            </div>
        </div>
    </header>

    <main class="container" style="padding: 40px 20px;">
        <h1 class="section-title" style="font-size: 32px; text-align: left;">Панель управления</h1>

        <!-- ЗАЯВКИ НА ЗАНЯТИЯ -->
        <h2 style="margin: 30px 0 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-clipboard-list" style="color: var(--primary);"></i> Заявки на занятия (<?= count($apps) ?>)
        </h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Пользователь</th>
                    <th>Секция</th>
                    <th>Телефон</th>
                    <th>Статус</th>
                    <th>Действие</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($apps)): ?>
                    <tr><td colspan="6" style="text-align:center; color:gray;">Заявок пока нет</td></tr>
                <?php endif; ?>
                <?php foreach ($apps as $a): ?>
                <tr>
                    <td>#<?= $a['id'] ?></td>
                    <td>
                        <b><?= htmlspecialchars($a['full_name']) ?></b><br>
                        <small style="color:gray;"><?= htmlspecialchars($a['email']) ?></small>
                    </td>
                    <td><?= htmlspecialchars($a['section']) ?></td>
                    <td><?= htmlspecialchars($a['phone']) ?></td>
                    <td>
                        <?php if ($a['status'] === 'new'): ?>
                            <span class="badge badge-new">На рассмотрении</span>
                        <?php elseif ($a['status'] === 'approved'): ?>
                            <span class="badge badge-approved">Одобрено</span>
                        <?php else: ?>
                            <span class="badge badge-rejected">Отклонено</span>
                        <?php endif; ?>
                    </td>
                    <td>
                        <?php if ($a['status'] === 'new'): ?>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="app_id" value="<?= $a['id'] ?>">
                                <input type="hidden" name="status" value="approved">
                                <button type="submit" name="update_status" class="btn-sm btn-approve" title="Одобрить"><i class="fas fa-check"></i></button>
                            </form>
                            <form method="POST" style="display:inline;">
                                <input type="hidden" name="app_id" value="<?= $a['id'] ?>">
                                <input type="hidden" name="status" value="rejected">
                                <button type="submit" name="update_status" class="btn-sm btn-reject" title="Отклонить"><i class="fas fa-times"></i></button>
                            </form>
                        <?php else: ?>
                            <span style="color: gray; font-size: 12px;">Обработано</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- СООБЩЕНИЯ ОБРАТНОЙ СВЯЗИ -->
        <h2 style="margin: 40px 0 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-envelope" style="color: var(--secondary);"></i> Сообщения с сайта (<?= count($feedback) ?>)
        </h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>Имя</th>
                    <th>Email</th>
                    <th>Сообщение</th>
                    <th>Дата</th>
                </tr>
            </thead>
            <tbody>
                <?php if(empty($feedback)): ?>
                    <tr><td colspan="4" style="text-align:center; color:gray;">Сообщений пока нет</td></tr>
                <?php endif; ?>
                <?php foreach ($feedback as $f): ?>
                <tr>
                    <td><b><?= htmlspecialchars($f['name']) ?></b></td>
                    <td><?= htmlspecialchars($f['email']) ?></td>
                    <td><?= nl2br(htmlspecialchars($f['message'])) ?></td>
                    <td><?= date('d.m.Y H:i', strtotime($f['created_at'])) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

        <!-- ТОВАРЫ -->
        <h2 style="margin: 40px 0 20px; display: flex; align-items: center; gap: 10px;">
            <i class="fas fa-box" style="color: var(--accent);"></i> Товары в каталоге (<?= count($products) ?>)
        </h2>
        <table class="admin-table">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Название</th>
                    <th>Категория</th>
                    <th>Цена</th>
                    <th>Наличие</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($products as $p): ?>
                <tr>
                    <td>#<?= $p['id'] ?></td>
                    <td><b><?= htmlspecialchars($p['name']) ?></b></td>
                    <td><?= htmlspecialchars($p['cat'] ?? 'Без категории') ?></td>
                    <td><?= $p['price'] ?> ₽</td>
                    <td><?= $p['stock'] ?? 0 ?> шт.</td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>

    </main>
</body>
</html>