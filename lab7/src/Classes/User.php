<?php
declare(strict_types=1);

namespace App\Classes;

/**
 * Класс пользователя.
 */
class User
{
    /**
     * Создаёт объект пользователя.
     *
     * @param string $name     Имя пользователя.
     * @param string $login    Логин пользователя.
     * @param string $password Пароль пользователя.
     */
    public function __construct(
        public string $name,
        public string $login,
        private string $password
    ) {
    }

    /**
     * Выводит информацию о пользователе.
     *
     * @return void
     */
    public function showInfo(): void
    {
        echo "<p>Имя: " . htmlspecialchars($this->name, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Логин: " . htmlspecialchars($this->login, ENT_QUOTES, 'UTF-8') . "<br>";
        echo "Пароль: скрыт</p>\n";
    }

    /**
     * Выводит сообщение об удалении пользователя.
     */
    public function __destruct()
    {
        echo "<p>Пользователь " . htmlspecialchars($this->login, ENT_QUOTES, 'UTF-8') . " удален.</p>\n";
    }
}