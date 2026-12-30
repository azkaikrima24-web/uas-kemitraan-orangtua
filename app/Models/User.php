<?php
namespace App\Models;
use App\Core\Database;
class User {
    public function byUsername(string $username): ?array {
        $s=Database::connect()->prepare('SELECT * FROM users WHERE username=? LIMIT 1'); $s->execute([$username]); return $s->fetch() ?: null;
    }
    public function byParentCredentials(string $nisn, string $phone): ?array {
        $s=Database::connect()->prepare('SELECT u.* FROM users u JOIN students s ON s.id=u.student_id WHERE s.nisn=? AND u.phone=? AND u.role="user" LIMIT 1');
        $s->execute([$nisn,$phone]); return $s->fetch() ?: null;
    }
}
