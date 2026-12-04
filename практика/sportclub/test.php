<?php
echo "<h1>PHP работает!</h1>";
echo "<p>Время на сервере: " . date('Y-m-d H:i:s') . "</p>";

// Проверка сессий
session_start();
$_SESSION['test'] = 'Hello';
echo "<p>Сессии работают: " . $_SESSION['test'] . "</p>";
?>