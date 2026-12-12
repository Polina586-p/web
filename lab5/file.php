<?php
// ЗАДАНИЕ 1
// 1. Устанавливаем константу для хранения имени файла
define('USERS_FILE', 'users.txt');

// 2. Проверяем, отправлялась ли форма и переданы ли нужные поля
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['fname'], $_POST['lname'])) {
    
    // 3. Фильтруем полученные значения
    $fname = htmlspecialchars(strip_tags(trim($_POST['fname'])), ENT_QUOTES, 'UTF-8');
    $lname = htmlspecialchars(strip_tags(trim($_POST['lname'])), ENT_QUOTES, 'UTF-8');

    // Проверяем, что поля не пустые после очистки от пробелов и тегов
    if ($fname !== '' && $lname !== '') {
        // 4. Формируем строку для записи в файл (с переносом строки PHP_EOL)
        $line = "{$fname} {$lname}" . PHP_EOL;

        // 5. Открываем соединение с файлом в режиме дозаписи ('a') и записываем строку
        $file = fopen(USERS_FILE, 'a');
        if ($file) {
            fwrite($file, $line);
            fclose($file);
        }

        // 6. Выполняем перезапрос текущей страницы (паттерн Post/Redirect/Get)
        header('Location: ' . $_SERVER['PHP_SELF']);
        exit;
    }
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Работа с файлами</title>
</head>
<body>

<h1>Заполните форму</h1>

<form method="post" action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>">

Имя: <input type="text" name="fname" required><br>
Фамилия: <input type="text" name="lname" required><br>

<br>

<input type="submit" value="Отправить!">

</form>

<?php
// ЗАДАНИЕ 2
// 1. Проверяем, существует ли файл
if (file_exists(USERS_FILE)) {
    // 2. Получаем содержимое файла в виде массива строк (игнорируя пустые строки и переносы)
    $lines = file(USERS_FILE, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);

    if (!empty($lines)) {
        echo "<h2>Список пользователей:</h2>";
        // 3. Выводим строки с порядковым номером
        foreach ($lines as $index => $userLine) {
            $lineNumber = $index + 1;
            echo "<p>{$lineNumber}. {$userLine}</p>";
        }
    }

    // 4. Выводим размер файла в байтах
    $fileSize = filesize(USERS_FILE);
    echo "<p><strong>Размер файла:</strong> {$fileSize} байт</p>";
}
?>

</body>
</html>
