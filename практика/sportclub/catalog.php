<?php session_start(); ?>
<!DOCTYPE html><html lang="ru"><head><meta charset="UTF-8"><title>Каталог | СпортКлуб</title>
<link rel="stylesheet" href="style.css"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"></head><body>
<header class="header"><div class="container"><div class="header__inner">
<a href="index.php" class="logo"><span class="logo__icon">🏆</span><span class="logo__text">Спорт<span>Клуб</span></span></a>
<nav class="nav"><ul class="nav__list">
<li><a href="index.php" class="nav__link">Главная</a></li>
<li><a href="schedule.php" class="nav__link">Расписание</a></li>
<li><a href="catalog.php" class="nav__link active">Каталог</a></li>
</ul></nav></div></div></header>
<main class="container" style="padding:120px 20px 60px">
<h1 class="section-title">Спортинвентарь</h1>
<div class="products__grid" id="productsGrid"></div>
</main>
<script>
fetch('api/products.php').then(r=>r.json()).then(list=>{
    document.getElementById('productsGrid').innerHTML = list.map(p=>`
    <div class="product-card">
        <div class="product-card__image"><img src="${p.image}" alt="${p.name}"></div>
        <div class="product-card__info">
            <h3 class="product-card__title">${p.name}</h3>
            <p class="product-card__desc">${p.description}</p>
            <div class="product-card__price">
                <span class="product-card__price-value">${p.price} <span>₽</span></span>
                <button class="product-card__add" onclick="addToCart(${p.id})"><i class="fas fa-plus"></i></button>
            </div>
        </div>
    </div>`).join('');
});
let cart = JSON.parse(localStorage.getItem('cart')||'[]');
function addToCart(id){ cart.push({id, qty:1}); localStorage.setItem('cart', JSON.stringify(cart)); alert('Добавлено в корзину'); }
</script>
</body></html>
