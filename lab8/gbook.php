<?php
declare(strict_types=1);

/**
 * Подключение к базе данных MySQL.
 *
 * @return mysqli|false Объект соединения или false при ошибке.
 */
function getDbConnection(): mysqli|false
{
    require_once __DIR__ . '/config.php';

    $link = mysqli_connect(DB_HOST, DB_USER, DB_PASSWORD, DB_NAME);

    if ($link === false) {
        return false;
    }

    mysqli_set_charset($link, DB_CHARSET);

    return $link;
}

/**
 * Фильтрация данных, полученных от пользователя.
 *
 * @param mysqli $link Соединение с базой данных.
 * @param string $value Исходное значение.
 * @return string Отфильтрованное значение.
 */
function filterData(mysqli $link, string $value): string
{
    $value = trim($value);
    $value = htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
    $value = mysqli_real_escape_string($link, $value);

    return $value;
}

$link = getDbConnection();

if ($link === false) {
    die('Ошибка подключения к базе данных');
}

/*
ЗАДАНИЕ 1
- Проверьте, была ли корректным образом отправлена форма
- Если она была отправлена: отфильтруйте полученные данные,
  сформируйте SQL-оператор на вставку данных в таблицу msgs
  и выполните его. После этого выполните перезапрос страницы
*/
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = filterData($link, (string)($_POST['name'] ?? ''));
    $email = filterData($link, (string)($_POST['email'] ?? ''));
    $msg = filterData($link, (string)($_POST['msg'] ?? ''));

    if ($name !== '' && $email !== '' && $msg !== '') {
        $sql = "INSERT INTO msgs (name, email, msg) VALUES ('$name', '$email', '$msg')";
        mysqli_query($link, $sql);
    }

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}

/*
ЗАДАНИЕ 3
- Проверьте, был ли запрос методом GET на удаление записи
- Если он был: отфильтруйте полученные данные,
  сформируйте SQL-оператор на удаление записи и выполните его.
  После этого выполните перезапрос страницы
*/
if (isset($_GET['del'])) {
    $id = (int)$_GET['del'];

    $sql = "DELETE FROM msgs WHERE id = $id";
    mysqli_query($link, $sql);

    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Гостевая книга</title>
</head>
<body>

<h1>Гостевая книга</h1>

<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">

Ваше имя:<br>
<input type="text" name="name"><br>
Ваш E-mail:<br>
<input type="email" name="email"><br>
Сообщение:<br>
<textarea name="msg" cols="50" rows="5"></textarea><br>
<br>
<input type="submit" value="Добавить!">

</form>

<?php
/*
ЗАДАНИЕ 2
- Сформируйте SQL-оператор на выборку всех данных из таблицы
  msgs в обратном порядке и выполните его
- Закройте соединение с БД
- Получите количество рядов и выведите его на экран
- В цикле выведите все сообщения и ссылку для удаления записи
*/
$sql = "SELECT * FROM msgs ORDER BY id DESC";
$result = mysqli_query($link, $sql);

mysqli_close($link);

if ($result !== false) {
    $count = mysqli_num_rows($result);
    echo "<p>Всего сообщений: $count</p>\n";

    while ($row = mysqli_fetch_assoc($result)) {
        echo "<p>\n";
        echo "<strong>" . $row['name'] . "</strong> (" . $row['email'] . ")<br>\n";
        echo $row['msg'] . "<br>\n";
        echo "<a href=\"" . $_SERVER['PHP_SELF'] . "?del=" . (int)$row['id'] . "\" "
            . "onclick=\"return confirm('Удалить это сообщение?');\">Удалить</a>\n";
        echo "</p>\n<hr>\n";
    }
}
?>

</body>
</html>