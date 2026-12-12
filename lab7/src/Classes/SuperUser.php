<?php
declare(strict_types=1);

namespace App\Classes;

require_once __DIR__ . '/User.php';

class SuperUser extends User
{
    public function __construct(
        string $name,
        string $login,
        string $password,
        public string $role
    ) {
        parent::__construct($name, $login, $password);
    }

    public function showInfo(): void
    {
        parent::showInfo();
        echo "<p>Роль: " . htmlspecialchars($this->role, ENT_QUOTES, 'UTF-8') . "</p>\n";
    }
}