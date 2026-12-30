<?php
namespace App\Core;
class Autoload {
    public static function register(): void {
        spl_autoload_register(function(string $class): void {
            $prefix = 'App\\';
            if (strncmp($class, $prefix, strlen($prefix)) !== 0) return;
            $path = __DIR__ . '/../' . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
            if (is_file($path)) require $path;
        });
    }
}
