<?php
declare(strict_types=1);

use App\Classes\User;
use App\Classes\SuperUser;

spl_autoload_register(function (string $class): void {
    $prefix = 'App\\Classes\\';

    if (str_starts_with($class, $prefix)) {
        $relative = substr($class, strlen($prefix));
        $file = __DIR__ . '/src/Classes/' . $relative . '.php';

        if (file_exists($file)) {
            require_once $file;
        }
    }
});

$user1 = new User('Иван Иванов', 'ivan', 'pass123');
$user2 = new User('Пётр Петров', 'petr', 'pass456');
$user3 = new User('Анна Сидорова', 'anna', 'pass789');

$user = new SuperUser('Ольга Смирнова', 'admin', 'adminpass', 'Администратор');

$user1->showInfo();
$user2->showInfo();
$user3->showInfo();
$user->showInfo();
?>