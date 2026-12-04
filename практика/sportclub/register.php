<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Регистрация | СпортКлуб</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <header class="header"><div class="container"><div class="header__inner">
        <a href="index.php" class="logo"><span class="logo__icon">🏆</span><span class="logo__text">Спорт<span>Клуб</span></span></a>
        <nav class="nav"><ul class="nav__list">
            <li><a href="index.php" class="nav__link">Главная</a></li>
            <li><a href="register.php" class="nav__link active">Регистрация</a></li>
        </ul></nav>
    </div></div></header>

    <main class="container" style="padding:120px 20px 60px; min-height: 80vh;">
        <div class="contact-form" style="max-width: 500px; margin: 0 auto;">
            <h3 style="text-align:center; margin-bottom: 30px;">Регистрация</h3>
            <form id="registerForm">
                <div class="form-group"><input type="text" name="full_name" placeholder="Ваше ФИО" required></div>
                <div class="form-group"><input type="email" name="email" placeholder="Email" required></div>
                <div class="form-group"><input type="password" name="password" placeholder="Пароль (мин. 6 символов)" required></div>
                <button type="submit" class="btn btn--primary btn--block">Создать аккаунт</button>
                <p style="text-align:center; margin-top: 20px; color: var(--gray);">
                    Уже есть аккаунт? <a href="login.php" style="color: var(--primary);">Войти</a>
                </p>
            </form>
        </div>
    </main>

    <script>
    document.getElementById('registerForm').addEventListener('submit', async (e) => {
        e.preventDefault();
        const form = e.target;
        const res = await fetch('api/register.php', {
            method: 'POST',
            headers: {'Content-Type': 'application/json'},
            body: JSON.stringify({
                full_name: form.querySelector('[name="full_name"]').value,
                email: form.querySelector('[name="email"]').value,
                password: form.querySelector('[name="password"]').value
            })
        });
        const data = await res.json();
        if (data.success) {
            alert('Аккаунт создан! Теперь войдите.');
            window.location.href = 'login.php';
        } else {
            alert((data.errors || [data.error || 'Ошибка']).join('\n'));
        }
    });
    </script>
</body>
</html>