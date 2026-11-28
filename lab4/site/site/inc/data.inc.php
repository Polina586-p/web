<?php
declare(strict_types=1);

$cols = (int) ($_GET['cols'] ?? 5);
$rows = (int) ($_GET['rows'] ?? 7);
$color = strip_tags(trim($_GET['color'] ?? 'lightgreen'));

$leftMenu = [
    ['link' => 'Домой', 'href' => 'index.php'],
    ['link' => 'О нас', 'href' => 'index.php?id=about'],
    ['link' => 'Контакты', 'href' => 'index.php?id=contact'],
    ['link' => 'Таблица умножения', 'href' => 'index.php?id=table'],
    ['link' => 'Калькулятор', 'href' => 'index.php?id=calc'],
];

