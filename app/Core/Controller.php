<?php
namespace App\Core;
class Controller {
    protected function view(string $file, array $data=[]): void {
        extract($data); require __DIR__ . '/../Views/layout/header.php';
        require __DIR__ . '/../Views/' . $file . '.php';
        require __DIR__ . '/../Views/layout/footer.php';
    }
    protected function requireLogin(): void {
        if (empty($_SESSION['user'])) { header('Location: ' . $this->url('/login')); exit; }
    }
    protected function requireAdmin(): void {
        $this->requireLogin();
        if ($_SESSION['user']['role'] !== 'admin') { http_response_code(403); exit('Akses ditolak. Halaman ini hanya untuk admin.'); }
    }
    protected function url(string $path): string {
        return rtrim(dirname($_SERVER['SCRIPT_NAME']), '/') . $path;
    }
    protected function redirect(string $path): never { header('Location: '.$this->url($path)); exit; }
    protected function csrf(): string {
        if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
        return $_SESSION['csrf'];
    }
    protected function verifyCsrf(): void {
        if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['_token'] ?? '')) { http_response_code(419); exit('Token form tidak valid. Muat ulang halaman.'); }
    }
}
