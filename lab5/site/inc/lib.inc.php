<?php

/**
 * Генерирует таблицу умножения определённого размера и цвета
 * 
 * @param int $cols Количество столбцов в генерируемой таблице (по умолчанию 10)
 * @param int $rows Количество строк в генерируемой таблице (по умолчанию 10)
 * @param string $color Цвет главных ячеек (по умолчанию "yellow")
 * 
 * @return int Количество вызовов функции
 */
function getTable(int $cols = 10, int $rows = 10, string $color = 'yellow'): int {
    static $count = 0;
    $count++;

    // Экранируем цвет для защиты от XSS-атак
    $safeColor = htmlspecialchars($color, ENT_QUOTES, 'UTF-8');

    echo "<table><tbody>";
    for ($i = 1; $i <= $rows; $i++) {
        echo "<tr>";
        for ($j = 1; $j <= $cols; $j++) {
            if ($i === 1 || $j === 1) {
                echo "<th style='background-color: {$safeColor};'>" . ($i * $j) . "</th>";
            } else {
                echo "<td>" . ($i * $j) . "</td>";
            }
        }
        echo "</tr>";
    }
    echo "</tbody></table>";

    return $count;
}

/**
 * Отрисовывает меню
 * 
 * @param array $menu Массив, содержащий структуру меню
 * @param bool $vertical Указывает, будет ли меню вертикальным (по умолчанию true)
 * 
 * @return void
 */
function getMenu(array $menu, bool $vertical = true): void {
    // Формируем атрибут класса заранее, чтобы не разрывать тег <ul>
    $classAttr = !$vertical ? " class='horizontal'" : "";
    
    echo "<ul{$classAttr}>";
    foreach ($menu as $item) {
        // Проверяем наличие ключей и экранируем вывод для безопасности
        $href = htmlspecialchars($item['href'] ?? '#', ENT_QUOTES, 'UTF-8');
        $link = htmlspecialchars($item['link'] ?? 'Без названия', ENT_QUOTES, 'UTF-8');
        
        echo "<li><a href='{$href}'>{$link}</a></li>";
    }
    echo "</ul>";
}
