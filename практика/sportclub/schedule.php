<?php
ini_set('display_errors', '1');
error_reporting(E_ALL);
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Расписание | СпортКлуб</title>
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
                        <li><a href="schedule.php" class="nav__link active">Расписание</a></li>
                        <li><a href="cabinet.php" class="nav__link">Личный кабинет</a></li>
                    </ul>
                </nav>
            </div>
        </div>
    </header>

    <main class="container" style="padding:120px 20px 60px; min-height: 80vh;">
        <h1 class="section-title" style="text-align: center;">Расписание занятий</h1>
        <p class="section-text" style="text-align: center; margin-bottom: 40px;">Выберите секцию или день недели для фильтрации</p>

        <!-- ФИЛЬТРЫ -->
        <div class="catalog__filters" style="justify-content: center; margin-bottom: 30px;">
            <div class="filters-group" style="display: flex; gap: 10px;">
                <select id="filterSection" class="sort-select">
                    <option value="all">Все секции</option>
                    <option value="Футбол">Футбол</option>
                    <option value="Волейбол">Волейбол</option>
                    <option value="Баскетбол">Баскетбол</option>
                    <option value="Плавание">Плавание</option>
                </select>
                <select id="filterDay" class="sort-select">
                    <option value="all">Все дни</option>
                    <option value="Понедельник">Понедельник</option>
                    <option value="Вторник">Вторник</option>
                    <option value="Среда">Среда</option>
                    <option value="Четверг">Четверг</option>
                    <option value="Пятница">Пятница</option>
                    <option value="Суббота">Суббота</option>
                </select>
            </div>
        </div>

        <!-- ТАБЛИЦА -->
        <div id="scheduleContainer">
            <?php
            $xmlFile = __DIR__ . '/xml/schedule.xml';
            
            if (file_exists($xmlFile)) {
                // Отключаем вывод ошибок libxml, чтобы не засорять экран
                libxml_use_internal_errors(true);
                $xml = simplexml_load_file($xmlFile);
                
                if ($xml === false) {
                    echo '<p style="color:red; text-align:center;">Ошибка в структуре XML-файла. Проверьте его содержимое.</p>';
                    foreach (libxml_get_errors() as $error) {
                        echo "<p style='color:gray; text-align:center; font-size:12px;'>" . $error->message . "</p>";
                    }
                } else {
                    echo '<table class="schedule-table">';
                    echo '<thead><tr><th>Секция</th><th>День</th><th>Время</th><th>Тренер</th><th>Место</th></tr></thead>';
                    echo '<tbody>';
                    foreach ($xml->lesson as $lesson) {
                        echo '<tr>';
                        echo '<td>' . htmlspecialchars((string)$lesson->section) . '</td>';
                        echo '<td>' . htmlspecialchars((string)$lesson->day) . '</td>';
                        echo '<td>' . htmlspecialchars((string)$lesson->time) . '</td>';
                        echo '<td>' . htmlspecialchars((string)$lesson->coach) . '</td>';
                        echo '<td>' . htmlspecialchars((string)$lesson->place) . '</td>';
                        echo '</tr>';
                    }
                    echo '</tbody>';
                    echo '</table>';
                }
            } else {
                echo '<p style="color:red; text-align:center;">Файл xml/schedule.xml не найден!</p>';
            }
            ?>
        </div>
    </main>

    <!-- СКРИПТ ФИЛЬТРАЦИИ (AJAX) -->
    <script>
    document.addEventListener('DOMContentLoaded', () => {
        const sectionSel = document.getElementById('filterSection');
        const daySel = document.getElementById('filterDay');
        const container = document.getElementById('scheduleContainer');

        async function filter() {
            const section = sectionSel.value;
            const day = daySel.value;
            try {
                const res = await fetch(`api/schedule.php?section=${encodeURIComponent(section)}&day=${encodeURIComponent(day)}`);
                const data = await res.json();

                if (data.length === 0) {
                    container.innerHTML = '<p style="text-align:center; color:gray;">По выбранным фильтрам занятий нет</p>';
                    return;
                }

                container.innerHTML = `
                    <table class="schedule-table">
                        <thead><tr><th>Секция</th><th>День</th><th>Время</th><th>Тренер</th><th>Место</th></tr></thead>
                        <tbody>
                            ${data.map(l => `<tr>
                                <td>${l.section}</td><td>${l.day}</td><td>${l.time}</td>
                                <td>${l.coach}</td><td>${l.place}</td>
                            </tr>`).join('')}
                        </tbody>
                    </table>`;
            } catch (e) {
                console.error(e);
                container.innerHTML = '<p style="color:red; text-align:center;">Ошибка загрузки расписания</p>';
            }
        }

        sectionSel?.addEventListener('change', filter);
        daySel?.addEventListener('change', filter);
    });
    </script>
</body>
</html>