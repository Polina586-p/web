<!DOCTYPE html>
<html lang="ru">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Загрузка файла на сервер</title>
</head>
<body>
  <div>
   <?php
   // 1. Проверяем, отправлялась ли форма методом POST и передан ли файл 'fupload'
   if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['fupload'])) {
       $file = $_FILES['fupload'];

       // Проверяем, что файл действительно был выбран (ошибка UPLOAD_ERR_NO_FILE = 4)
       if ($file['error'] !== UPLOAD_ERR_NO_FILE) {
           
           // 2. Выводим основную информацию о файле
           $safeName = htmlspecialchars($file['name'], ENT_QUOTES, 'UTF-8');
           $safeTmpName = htmlspecialchars($file['tmp_name'], ENT_QUOTES, 'UTF-8');
           $safeBrowserType = htmlspecialchars($file['type'], ENT_QUOTES, 'UTF-8');

           echo "<h3>Информация о загруженном файле:</h3>";
           echo "<ul>";
           echo "<li><strong>Имя файла:</strong> {$safeName}</li>";
           echo "<li><strong>Размер файла:</strong> {$file['size']} байт</li>";
           echo "<li><strong>Временный файл:</strong> {$safeTmpName}</li>";
           echo "<li><strong>Тип (от браузера):</strong> {$safeBrowserType}</li>";
           echo "<li><strong>Код ошибки:</strong> {$file['error']}</li>";

           // Если файл успешно загружен во временную директорию без ошибок
           if ($file['error'] === UPLOAD_ERR_OK && is_uploaded_file($file['tmp_name'])) {
               
               // 3. Определяем реальный MIME-тип файла с помощью модуля Fileinfo
               $realMimeType = mime_content_type($file['tmp_name']);
               echo "<li><strong>Реальный MIME-тип (Fileinfo):</strong> {$realMimeType}</li>";
               echo "</ul>";

               // 4. Проверяем, является ли файл изображением JPEG
               if ($realMimeType === 'image/jpeg') {
                   $uploadDir = __DIR__ . '/upload';

                   // Создаем папку upload, если она еще не существует
                   if (!is_dir($uploadDir)) {
                       mkdir($uploadDir, 0755, true);
                   }

                   // Вычисляем SHA-256 хеш содержимого файла и формируем новое имя
                   $sha256Hash = hash_file('sha256', $file['tmp_name']);
                   $newFileName = $sha256Hash . '.jpg';
                   $destination = $uploadDir . '/' . $newFileName;

                   // Перемещаем файл из временной папки в каталог upload
                   if (move_uploaded_file($file['tmp_name'], $destination)) {
                       echo "<p style='color: green;'>Файл успешно сохранен в каталог <code>upload</code> под именем <strong>{$newFileName}</strong>.</p>";
                   } else {
                       echo "<p style='color: red;'>Ошибка: не удалось переместить файл в каталог upload.</p>";
                   }
               } else {
                   echo "<p style='color: orange;'>Файл не был сохранен: разрешена загрузка только изображений формата JPEG (image/jpeg).</p>";
               }
           } else {
               echo "</ul>";
               echo "<p style='color: red;'>При загрузке файла возникла ошибка (код: {$file['error']}).</p>";
           }
       } else {
           echo "<p style='color: red;'>Файл не был выбран!</p>";
       }
   }
   ?>
  </div>

  <form enctype="multipart/form-data"
        action="<?= htmlspecialchars($_SERVER['PHP_SELF'], ENT_QUOTES, 'UTF-8') ?>" method="post">
    <p>
      <input type="hidden" name="MAX_FILE_SIZE" value="10485760">
      <input type="file" name="fupload"><br>
      <button type="submit">Загрузить</button>
    </p>
  </form>
</body>
</html>
