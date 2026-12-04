document.addEventListener('DOMContentLoaded', initApp);

async function initApp() {
    initPreloader();
    initHeader();
    await loadSections();
    await loadSectionSelect();
    initApplyForm();
    initContactForm();
}

function initPreloader() {
    const preloader = document.querySelector('.preloader');
    if (preloader) {
        setTimeout(() => {
            preloader.classList.add('fade-out');
            setTimeout(() => preloader.style.display = 'none', 500);
        }, 800);
    }
}

function initHeader() {
    const header = document.getElementById('header');
    const burger = document.getElementById('burger');
    const nav = document.getElementById('nav');
    window.addEventListener('scroll', () => header.classList.toggle('scrolled', window.scrollY > 100));
    burger?.addEventListener('click', () => {
        burger.classList.toggle('active');
        nav.classList.toggle('active');
    });
}

async function loadSections() {
    const grid = document.getElementById('sectionsGrid');
    if (!grid) return;
    try {
        const res = await fetch('api/sections.php');
        const sections = await res.json();
        if (sections.length === 0) {
            grid.innerHTML = '<p style="text-align:center; width:100%; grid-column: 1/-1;">Секции пока не добавлены в базу</p>';
            return;
        }
        grid.innerHTML = sections.map(s => `
            <div class="category-card">
                <div class="category-card__icon"><i class="fas fa-futbol"></i></div>
                <h3 class="category-card__title">${s.name}</h3>
                <p class="category-card__text">${s.description}</p>
                <p class="category-card__text" style="font-size: 13px; margin-top: 10px;">
                    <b><i class="fas fa-user-tie"></i></b> ${s.coach}<br>
                    <b><i class="fas fa-clock"></i></b> ${s.schedule_info}
                </p>
            </div>
        `).join('');
    } catch (e) { console.error(e); }
}

async function loadSectionSelect() {
    const sel = document.getElementById('sectionSelect');
    if (!sel) return;
    try {
        const res = await fetch('api/sections.php');
        const sections = await res.json();
        sel.innerHTML = '<option value="">Выберите секцию</option>' +
            sections.map(s => `<option value="${s.id}">${s.name}</option>`).join('');
    } catch (e) { console.error(e); }
}

function initApplyForm() {
    const form = document.getElementById('applyForm');
    if (!form) return;
    form.addEventListener('submit', async e => {
        e.preventDefault();
        const payload = {
            section_id: form.querySelector('[name="section_id"]').value,
            phone: form.querySelector('[name="phone"]').value,
            comment: form.querySelector('[name="comment"]').value
        };
        try {
            const res = await fetch('api/apply.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (data.success) {
                alert('Заявка успешно отправлена! Посмотреть статус можно в личном кабинете.');
                form.reset();
            } else {
                alert(data.error || 'Ошибка отправки');
            }
        } catch {
            alert('Ошибка сети. Проверьте подключение.');
        }
    });
}

function initContactForm() {
    const form = document.getElementById('contactForm');
    if (!form) return;
    form.addEventListener('submit', async e => {
        e.preventDefault();
        const payload = {
            name: form.querySelector('[name="name"]').value,
            email: form.querySelector('[name="email"]').value,
            message: form.querySelector('[name="message"]').value
        };
        try {
            const res = await fetch('api/feedback.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify(payload)
            });
            const data = await res.json();
            if (data.success) {
                alert('Сообщение отправлено!');
                form.reset();
            } else {
                alert(data.error || 'Ошибка отправки');
            }
        } catch {
            alert('Ошибка сети.');
        }
    });
}