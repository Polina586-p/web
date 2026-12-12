<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Галерея</title>
    <style>
        .gallery { display: flex; flex-wrap: wrap; gap: 15px; }
        .gallery img { width: 200px; height: 200px; object-fit: cover; border: 1px solid #ccc; }
    </style>
</head>
<body>

<h1>Галерея</h1>

<div class="gallery">
<?php
// Получаем список всех файлов в текущей папке
$files = scandir('.');

foreach ($files as $file) {
    // Выбираем только картинки по расширению
    if (preg_match('/\.(jpg|jpeg|png|gif|webp)$/i', $file)) {
        echo "<img src='$file' alt='$file'>";
    }
}
?>
</div>

</body>
</html>

