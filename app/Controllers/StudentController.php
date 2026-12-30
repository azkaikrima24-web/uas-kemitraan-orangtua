<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Student;
class StudentController extends Controller {
    public function index(): void {
        $this->requireAdmin(); $q=trim($_GET['q'] ?? ''); $page=max(1,(int)($_GET['page'] ?? 1));
        $result=(new Student())->paginate($q,$page);
        $this->view('students/index',['title'=>'Data Siswa','q'=>$q,'page'=>$page]+$result);
    }
    public function create(): void { $this->requireAdmin(); $this->view('students/form',['title'=>'Tambah Siswa','student'=>null]); }
    public function store(): void { $this->requireAdmin(); $this->verifyCsrf(); (new Student())->create($this->data()); $this->redirect('/students'); }
    public function edit(): void { $this->requireAdmin(); $s=(new Student())->find((int)($_GET['id'] ?? 0)); if(!$s) $this->redirect('/students'); $this->view('students/form',['title'=>'Edit Siswa','student'=>$s]); }
    public function update(): void { $this->requireAdmin(); $this->verifyCsrf(); (new Student())->update((int)$_POST['id'],$this->data()); $this->redirect('/students'); }
    public function delete(): void { $this->requireAdmin(); $this->verifyCsrf(); (new Student())->delete((int)$_POST['id']); $this->redirect('/students'); }
    private function data(): array { return ['nisn'=>trim($_POST['nisn'] ?? ''),'name'=>trim($_POST['name'] ?? ''),'class_name'=>trim($_POST['class_name'] ?? ''),'phone_parent'=>trim($_POST['phone_parent'] ?? '')]; }
}
