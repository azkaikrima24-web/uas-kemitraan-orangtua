<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\User;
class AuthController extends Controller {
    public function showLogin(): void {
        if (!empty($_SESSION['user'])) $this->redirect('/dashboard');
        $this->view('auth/login',['title'=>'Masuk','error'=>$_SESSION['login_error'] ?? null]); unset($_SESSION['login_error']);
    }
    public function login(): void {
        $this->verifyCsrf(); $model=new User(); $role=$_POST['role'] ?? 'admin';
        if ($role==='user') {
            $u=$model->byParentCredentials(trim($_POST['nisn'] ?? ''),trim($_POST['phone'] ?? ''));
            $valid=$u!==null;
        } else {
            $u=$model->byUsername(trim($_POST['username'] ?? ''));
            $valid=$u && password_verify($_POST['password'] ?? '',$u['password']);
        }
        if (!$valid) { $_SESSION['login_error']='Data login tidak cocok. Periksa kembali username/password atau NISN/nomor HP.'; $this->redirect('/login'); }
        session_regenerate_id(true);
        $_SESSION['user']=['id'=>(int)$u['id'],'name'=>$u['name'],'role'=>$u['role'],'student_id'=>$u['student_id']];
        $this->redirect('/dashboard');
    }
    public function logout(): void { $_SESSION=[]; session_destroy(); header('Location: '.rtrim(dirname($_SERVER['SCRIPT_NAME']),'/').'/login'); exit; }
}
