<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Галерея изображений</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 20px; background: #f4f4f4; }
        h2 { text-align: center; }
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 15px;
            max-width: 1000px;
            margin: 0 auto;
        }
        .gallery-item {
            background: #fff;
            padding: 10px;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            text-align: center;
        }
        .gallery-item img {
            max-width: 100%;
            height: 180px;
            object-fit: cover;
            border-radius: 4px;
        }
    </style>
</head>
<body>

<h2>Галерея загруженных изображений</h2>
<div class="gallery">
<?php
// Получаем список всех файлов в текущей директории
$files = scandir(__DIR__);
$allowedExt = ['jpg', 'jpeg', 'png', 'gif', 'webp'];

foreach ($files as $file) {
    // Пропускаем ссылки на текущую и родительскую директории
    if ($file === '.' || $file === '..') {
        continue;
    }

    // Проверяем расширение файла
    $ext = strtolower(pathinfo($file, PATHINFO_EXTENSION));
    if (in_array($ext, $allowedExt)) {
        $safeFile = htmlspecialchars($file);
        echo "<div class='gallery-item'>";
        echo "<a href='$safeFile' target='_blank'><img src='$safeFile' alt='$safeFile'></a>";
        echo "</div>";
    }
}
?>
</div>

</body>
</html>
