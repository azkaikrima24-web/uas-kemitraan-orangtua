<?php
namespace App\Core;
use PDO;
use PDOException;
class Database {
    private static ?PDO $connection = null;
    public static function connect(): PDO {
        if (!self::$connection) {
            $c = require __DIR__ . '/../../config/database.php';
            try {
                self::$connection = new PDO(
                    "mysql:host={$c['host']};dbname={$c['name']};charset=utf8mb4",
                    $c['user'], $c['pass'],
                    [PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE=>PDO::FETCH_ASSOC]
                );
            } catch (PDOException $e) {
                http_response_code(500);
                exit('Koneksi database gagal. Periksa config/database.php dan pastikan MySQL aktif.');
            }
        }
        return self::$connection;
    }
}
