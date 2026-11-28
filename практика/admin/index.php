<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="DetailPro — премиальный детейлинг-центр в Тюмени. Профессиональная автохимия, аксессуары и услуги ухода за автомобилем.">
    <title>DetailPro | Премиальный детейлинг</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="preloader">
        <div class="loader"></div>
    </div>

    <header class="header" id="header">
        <div class="container">
            <div class="header__inner">
                <a href="#" class="logo">
                    <span class="logo__icon">✨</span>
                    <span class="logo__text">Detail<span>Pro</span></span>
                </a>

                <nav class="nav" id="nav">
                    <ul class="nav__list">
                        <li class="nav__item"><a href="#home" class="nav__link active">Главная</a></li>
                        <li class="nav__item"><a href="#catalog" class="nav__link">Каталог</a></li>
                        <li class="nav__item"><a href="#about" class="nav__link">О нас</a></li>
                        <li class="nav__item"><a href="#reviews" class="nav__link">Отзывы</a></li>
                        <li class="nav__item"><a href="#contacts" class="nav__link">Контакты</a></li>
                    </ul>
                </nav>

                <div class="header__actions">
                    <button class="cart-btn" id="cartBtn">
                        <i class="fas fa-shopping-bag"></i>
                        <span class="cart-count" id="cartCount">0</span>
                    </button>
                    <button class="burger" id="burger">
                        <span></span>
                        <span></span>
                        <span></span>
                    </button>
                </div>
            </div>
        </div>
    </header>

    <div class="cart" id="cart">
        <div class="cart__overlay" id="cartOverlay"></div>
        <div class="cart__sidebar">
            <div class="cart__header">
                <h3 class="cart__title">Корзина</h3>
                <button class="cart__close" id="cartClose">
                    <i class="fas fa-times"></i>
                </button>
            </div>
            <div class="cart__items" id="cartItems"></div>
            <div class="cart__footer">
                <div class="cart__total">
                    <span>Итого:</span>
                    <span class="cart__total-price" id="cartTotal">0 ₽</span>
                </div>
                <button class="btn btn--primary btn--block" id="checkoutBtn">
                    Оформить заказ
                </button>
            </div>
        </div>
    </div>

    <main>
        <section class="hero" id="home">
            <div class="container">
                <div class="hero__content">
                    <span class="hero__subtitle">Премиальный детейлинг</span>
                    <h1 class="hero__title">
                        Идеальный уход<br>
                        за вашим <span>автомобилем</span>
                    </h1>
                    <p class="hero__text">
                        Профессиональная косметика и аксессуары для безупречного вида вашего авто
                    </p>
                    <div class="hero__btns">
                        <a href="#catalog" class="btn btn--primary">Перейти в каталог</a>
                        <a href="#about" class="btn btn--outline">Узнать больше</a>
                    </div>
                </div>
                <div class="hero__stats">
                    <div class="stat-item">
                        <div class="stat-item__number">5000+</div>
                        <div class="stat-item__text">Довольных клиентов</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-item__number">300+</div>
                        <div class="stat-item__text">Товаров в наличии</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-item__number">24/7</div>
                        <div class="stat-item__text">Поддержка</div>
                    </div>
                </div>
            </div>
            <div class="hero__bg">
                <div class="hero__shape hero__shape--1"></div>
                <div class="hero__shape hero__shape--2"></div>
            </div>
        </section>

        <section class="categories">
            <div class="container">
                <div class="section-header">
                    <span class="section-subtitle">Категории</span>
                    <h2 class="section-title">Выберите категорию</h2>
                    <p class="section-text">У нас есть всё необходимое для профессионального ухода</p>
                </div>
                <div class="categories__grid">
                    <div class="category-card" data-category="shampoo">
                        <div class="category-card__icon"><i class="fas fa-soap"></i></div>
                        <h3 class="category-card__title">Шампуни</h3>
                        <p class="category-card__text">Бесконтактные и ручные мойки</p>
                        <span class="category-card__link">Смотреть <i class="fas fa-arrow-right"></i></span>
                    </div>
                    <div class="category-card" data-category="wax">
                        <div class="category-card__icon"><i class="fas fa-oil-can"></i></div>
                        <h3 class="category-card__title">Защита кузова</h3>
                        <p class="category-card__text">Воски, полироли, керамика</p>
                        <span class="category-card__link">Смотреть <i class="fas fa-arrow-right"></i></span>
                    </div>
                    <div class="category-card" data-category="interior">
                        <div class="category-card__icon"><i class="fas fa-couch"></i></div>
                        <h3 class="category-card__title">Уход за салоном</h3>
                        <p class="category-card__text">Очистители, кондиционеры</p>
                        <span class="category-card__link">Смотреть <i class="fas fa-arrow-right"></i></span>
                    </div>
                    <div class="category-card" data-category="tools">
                        <div class="category-card__icon"><i class="fas fa-tools"></i></div>
                        <h3 class="category-card__title">Инструменты</h3>
                        <p class="category-card__text">Микрофибра, щетки, аппликаторы</p>
                        <span class="category-card__link">Смотреть <i class="fas fa-arrow-right"></i></span>
                    </div>
                </div>
            </div>
        </section>

        <section class="catalog" id="catalog">
            <div class="container">
                <div class="section-header">
                    <span class="section-subtitle">Наши товары</span>
                    <h2 class="section-title">Популярные товары</h2>
                    <p class="section-text">Только проверенные бренды и профессиональная косметика</p>
                </div>
                <div class="catalog__filters">
                    <div class="filters-group">
                        <button class="filter-btn active" data-filter="all">Все</button>
                        <button class="filter-btn" data-filter="shampoo">Шампуни</button>
                        <button class="filter-btn" data-filter="wax">Защита</button>
                        <button class="filter-btn" data-filter="interior">Салон</button>
                        <button class="filter-btn" data-filter="tools">Инструменты</button>
                    </div>
                    <select class="sort-select" id="sortFilter">
                        <option value="default">Сортировка: по умолчанию</option>
                        <option value="price-asc">Цена: по возрастанию</option>
                        <option value="price-desc">Цена: по убыванию</option>
                        <option value="name">По названию</option>
                    </select>
                </div>
                <div class="products__grid" id="productsGrid"></div>
            </div>
        </section>

        <section class="features">
            <div class="container">
                <div class="features__grid">
                    <div class="feature-card">
                        <div class="feature-card__icon"><i class="fas fa-truck"></i></div>
                        <h4>Бесплатная доставка</h4>
                        <p>При заказе от 3000 ₽</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-card__icon"><i class="fas fa-shield-alt"></i></div>
                        <h4>Гарантия качества</h4>
                        <p>100% оригинальная продукция</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-card__icon"><i class="fas fa-clock"></i></div>
                        <h4>Быстрая отправка</h4>
                        <p>В день заказа</p>
                    </div>
                    <div class="feature-card">
                        <div class="feature-card__icon"><i class="fas fa-star"></i></div>
                        <h4>Накопительные скидки</h4>
                        <p>До 15% для постоянных</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="about" id="about">
            <div class="container">
                <div class="about__grid">
                    <div class="about__content">
                        <span class="section-subtitle">О компании</span>
                        <h2 class="section-title">DetailPro — это профессиональный подход</h2>
                        <div class="about__text">
                            <p>Мы собрали лучшие мировые бренды детейлинга в одном месте. Наша команда состоит из опытных детейлеров, которые тестируют каждый продукт перед тем, как предложить его вам.</p>
                            <p>Мы не просто продаем — мы консультируем и помогаем выбрать идеальные средства именно для вашего автомобиля.</p>
                        </div>
                        <div class="about__features">
                            <div class="about-feature"><i class="fas fa-check-circle"></i><span>Более 10 лет на рынке</span></div>
                            <div class="about-feature"><i class="fas fa-check-circle"></i><span>Сотрудничаем с 50+ брендами</span></div>
                            <div class="about-feature"><i class="fas fa-check-circle"></i><span>Профессиональная консультация</span></div>
                        </div>
                    </div>
                    <div class="about__image">
                        <img src="img/Logo.jpg" alt="О нас">
                        <div class="about__experience">
                            <span class="experience-number">10+</span>
                            <span class="experience-text">лет опыта</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="reviews" id="reviews">
            <div class="container">
                <div class="section-header">
                    <span class="section-subtitle">Отзывы</span>
                    <h2 class="section-title">Что говорят наши клиенты</h2>
                </div>
                <div class="reviews__grid" id="reviewsGrid">
                    <div class="review-card">
                        <div class="review-card__rating">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="review-card__text">"Отличный магазин! Заказывал шампунь и воск. Пришло всё быстро, качество отличное. Буду заказывать ещё!"</p>
                        <div class="review-card__author">
                            <img src="https://randomuser.me/api/portraits/men/1.jpg" alt="Александр">
                            <div><h4>Александр Петров</h4><span>BMW X5</span></div>
                        </div>
                    </div>
                    <div class="review-card">
                        <div class="review-card__rating">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="review-card__text">"Очень довольна консультацией! Помогли подобрать средства для ухода за салоном. Результат превзошёл ожидания!"</p>
                        <div class="review-card__author">
                            <img src="https://randomuser.me/api/portraits/women/1.jpg" alt="Елена">
                            <div><h4>Елена Смирнова</h4><span>Mercedes GLC</span></div>
                        </div>
                    </div>
                    <div class="review-card">
                        <div class="review-card__rating">
                            <i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i><i class="fas fa-star"></i>
                        </div>
                        <p class="review-card__text">"Профессиональный подход к делу. Все средства оригинальные, цены адекватные. Рекомендую!"</p>
                        <div class="review-card__author">
                            <img src="https://randomuser.me/api/portraits/men/2.jpg" alt="Дмитрий">
                            <div><h4>Дмитрий Иванов</h4><span>Audi Q7</span></div>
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
                            <div class="contact-item">
                                <div class="contact-item__icon"><i class="fas fa-map-marker-alt"></i></div>
                                <div><h4>Адрес</h4><p>г. Тюмень, ул. Луначарского, 19</p></div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-item__icon"><i class="fas fa-phone-alt"></i></div>
                                <div><h4>Телефон</h4><p>+7 (919) 939-10-65</p></div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-item__icon"><i class="fas fa-envelope"></i></div>
                                <div><h4>Email</h4><p>info@detailpro.ru</p></div>
                            </div>
                            <div class="contact-item">
                                <div class="contact-item__icon"><i class="fas fa-clock"></i></div>
                                <div><h4>Режим работы</h4><p>Пн-Вс: 10:00 - 20:00</p></div>
                            </div>
                        </div>
                        <div class="contacts__social">
                            <a href="#" class="social-link"><i class="fab fa-instagram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-telegram"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-whatsapp"></i></a>
                            <a href="#" class="social-link"><i class="fab fa-youtube"></i></a>
                        </div>
                    </div>
                    <form class="contact-form" id="contactForm">
                        <h3>Остались вопросы?</h3>
                        <p>Напишите нам, и мы ответим в ближайшее время</p>
                        <div class="form-group"><input type="text" name="name" placeholder="Ваше имя" required></div>
                        <div class="form-group"><input type="email" name="email" placeholder="Ваш Email" required></div>
                        <div class="form-group"><textarea name="message" placeholder="Ваше сообщение" rows="5" required></textarea></div>
                        <button type="submit" class="btn btn--primary btn--block">Отправить сообщение</button>
                    </form>
                </div>
            </div>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <div class="footer__grid">
                <div class="footer__info">
                    <a href="#" class="logo footer__logo">
                        <span class="logo__icon">✨</span>
                        <span class="logo__text">Detail<span>Pro</span></span>
                    </a>
                    <p class="footer__text">Профессиональный детейлинг для тех, кто ценит качество</p>
                    <div class="footer__social">
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-telegram"></i></a>
                        <a href="#"><i class="fab fa-whatsapp"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                    </div>
                </div>
                <div class="footer__nav">
                    <h4>Меню</h4>
                    <ul>
                        <li><a href="#home">Главная</a></li>
                        <li><a href="#catalog">Каталог</a></li>
                        <li><a href="#about">О нас</a></li>
                        <li><a href="#reviews">Отзывы</a></li>
                        <li><a href="#contacts">Контакты</a></li>
                    </ul>
                </div>
                <div class="footer__nav">
                    <h4>Категории</h4>
                    <ul>
                        <li><a href="#" class="footer-category" data-category="shampoo">Шампуни</a></li>
                        <li><a href="#" class="footer-category" data-category="wax">Защита кузова</a></li>
                        <li><a href="#" class="footer-category" data-category="interior">Уход за салоном</a></li>
                        <li><a href="#" class="footer-category" data-category="tools">Инструменты</a></li>
                    </ul>
                </div>
                <div class="footer__contacts">
                    <h4>Контакты</h4>
                    <ul>
                        <li><i class="fas fa-phone"></i> +7 (919) 939-10-65</li>
                        <li><i class="fas fa-envelope"></i> info@detailpro.ru</li>
                        <li><i class="fas fa-map-marker-alt"></i> Тюмень, ул. Луначарского, 19</li>
                    </ul>
                </div>
            </div>
            <div class="footer__bottom">
                <p>&copy; 2026 DetailPro. Все права защищены</p>
            </div>
        </div>
    </footer>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>
    <script src="script.js"></script>
</body>
</html>