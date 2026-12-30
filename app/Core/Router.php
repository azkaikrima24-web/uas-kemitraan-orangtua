<?php
namespace App\Core;
class Router {
    private array $routes = ['GET'=>[], 'POST'=>[]];
    public function get(string $path, array $handler): void { $this->routes['GET'][$path] = $handler; }
    public function post(string $path, array $handler): void { $this->routes['POST'][$path] = $handler; }
    public function dispatch(string $method, string $uri): void {
        $base = rtrim(dirname($_SERVER['SCRIPT_NAME']), '/');
        if ($base && str_starts_with($uri, $base)) $uri = substr($uri, strlen($base));
        $uri = '/' . trim($uri, '/'); if ($uri === '//') $uri = '/';
        $handler = $this->routes[$method][$uri] ?? null;
        if (!$handler) { http_response_code(404); echo '404 - Halaman tidak ditemukan'; return; }
        (new $handler[0])->{$handler[1]}();
    }
}
