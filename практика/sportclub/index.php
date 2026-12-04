<?php session_start(); ?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Спортивный клуб ГАПОУ ТО «ТКПСТ» — секции, расписание занятий, запись на тренировки и каталог спортинвентаря.">
    <title>Спортивный клуб ТКПСТ | Секции и расписание</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="preloader"><div class="loader"></div></div>

    <header class="header" id="header">
        <div class="container">
            <div class="header__inner">
                <a href="index.php" class="logo">
                    <span class="logo__icon">🏆</span>
                    <span class="logo__text">Спорт<span>Клуб</span></span>
                </a>
                <nav class="nav" id="nav">
                    <ul class="nav__list">
                        <li class="nav__item"><a href="#home" class="nav__link active">Главная</a></li>
                        <li class="nav__item"><a href="#sections" class="nav__link">Секции</a></li>
                        <li class="nav__item"><a href="schedule.php" class="nav__link">Расписание</a></li>
                        <li class="nav__item"><a href="#apply" class="nav__link">Запись</a></li>
                        <li class="nav__item"><a href="catalog.php" class="nav__link">Каталог</a></li>
                        <li class="nav__item"><a href="#contacts" class="nav__link">Контакты</a></li>
                    </ul>
                </nav>
                <div class="header__actions">
                    <a href="cabinet.php" class="cart-btn" title="Личный кабинет">
                        <i class="fas fa-user"></i>
                    </a>
                    <button class="burger" id="burger"><span></span><span></span><span></span></button>
                </div>
            </div>
        </div>
    </header>

    <main>
        <section class="hero" id="home">
            <div class="container">
                <div class="hero__content">
                    <span class="hero__subtitle">Спортивный клуб колледжа</span>
                    <h1 class="hero__title">Занимайся спортом<br>в <span>ТКПСТ</span></h1>
                    <p class="hero__text">Футбол, волейбол, баскетбол, плавание — выбери секцию и запишись на тренировку</p>
                    <div class="hero__btns">
                        <a href="#sections" class="btn btn--primary">Выбрать секцию</a>
                        <a href="schedule.php" class="btn btn--outline">Расписание</a>
                    </div>
                </div>
                <div class="hero__stats">
                    <div class="stat-item"><div class="stat-item__number">4</div><div class="stat-item__text">Секции</div></div>
                    <div class="stat-item"><div class="stat-item__number">500+</div><div class="stat-item__text">Участников</div></div>
                    <div class="stat-item"><div class="stat-item__number">24/7</div><div class="stat-item__text">Запись онлайн</div></div>
                </div>
            </div>
            <div class="hero__bg">
                <div class="hero__shape hero__shape--1"></div>
                <div class="hero__shape hero__shape--2"></div>
            </div>
        </section>

        <section class="categories" id="sections">
            <div class="container">
                <div class="section-header">
                    <span class="section-subtitle">Секции</span>
                    <h2 class="section-title">Выберите направление</h2>
                    <p class="section-text">Занятия для студентов и сотрудников колледжа</p>
                </div>
                <div class="categories__grid" id="sectionsGrid"></div>
            </div>
        </section>

        <section class="about" id="apply">
            <div class="container">
                <div class="about__grid">
                    <div class="about__content">
                        <span class="section-subtitle">Запись</span>
                        <h2 class="section-title">Записаться на занятие</h2>
                        <p class="about__text">Выберите секцию и оставьте заявку — мы свяжемся с вами.</p>
                        
                        <form id="applyForm" class="contact-form" style="margin-top:20px">
                            <div class="form-group">
                                <select name="section_id" id="sectionSelect" class="sort-select" style="width:100%" required></select>
                            </div>
                            <div class="form-group"><input type="tel" name="phone" placeholder="Телефон" required></div>
                            <div class="form-group"><textarea name="comment" placeholder="Комментарий" rows="3"></textarea></div>
                            <button type="submit" class="btn btn--primary btn--block">Отправить заявку</button>
                        </form>
                    </div>
                    
                    <div class="about__image" style="background: var(--gradient); border-radius: 30px; min-height: 450px; display: flex; align-items: center; justify-content: center; position: relative; box-shadow: var(--shadow-lg);">
                        <i class="fas fa-trophy" style="font-size: 150px; color: rgba(255,255,255,0.15);"></i>
                        <div class="about__experience">
                            <span class="experience-number">10+</span>
                            <span class="experience-text">лет спорта</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="contacts" id="contacts">
            <div class="container">
                <div class="contacts__grid">
                    <div class="contacts__info">
                        <span class="section-subtitle">Контакты</span>
                        <h2 class="section-title">Свяжитесь с нами</h2>
                        <div class="contacts__list">
                            <div class="contact-item"><div class="contact-item__icon"><i class="fas fa-map-marker-alt"></i></div><div><h4>Адрес</h4><p>г. Тюмень, ул. Луначарского, 19</p></div></div>
                            <div class="contact-item"><div class="contact-item__icon"><i class="fas fa-phone-alt"></i></div><div><h4>Телефон</h4><p>+7 (919) 939-10-65</p></div></div>
                            <div class="contact-item"><div class="contact-item__icon"><i class="fas fa-envelope"></i></div><div><h4>Email</h4><p>sport@tkpst.ru</p></div></div>
                        </div>
                    </div>
                    <form id="contactForm" class="contact-form">
                        <h3>Остались вопросы?</h3>
                        <p>Напишите нам, и мы ответим</p>
                        <div class="form-group"><input type="text" name="name" placeholder="Ваше имя" required></div>
                        <div class="form-group"><input type="email" name="email" placeholder="Ваш Email" required></div>
                        <div class="form-group"><textarea name="message" placeholder="Сообщение" rows="4" required></textarea></div>
                        <button type="submit" class="btn btn--primary btn--block">Отправить</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__info">
                    <a href="index.php" class="logo footer__logo"><span class="logo__icon">🏆</span><span class="logo__text">Спорт<span>Клуб</span></span></a>
                    <p class="footer__text">Спортивный клуб ГАПОУ ТО «ТКПСТ»</p>
                </div>
                <div class="footer__nav"><h4>Меню</h4><ul>
                    <li><a href="#home">Главная</a></li>
                    <li><a href="#sections">Секции</a></li>
                    <li><a href="schedule.php">Расписание</a></li>
                    <li><a href="catalog.php">Каталог</a></li>
                </ul></div>
                <div class="footer__nav"><h4>Разделы</h4><ul>
                    <li><a href="cabinet.php">Личный кабинет</a></li>
                </ul></div>
                <div class="footer__contacts"><h4>Контакты</h4><ul>
                    <li><i class="fas fa-phone"></i> +7 (919) 939-10-65</li>
                    <li><i class="fas fa-envelope"></i> sport@tkpst.ru</li>
                </ul></div>
            </div>
            <div class="footer__bottom"><p>&copy; 2026 Спортивный клуб ТКПСТ</p></div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="script.js"></script>
</body>
</html>