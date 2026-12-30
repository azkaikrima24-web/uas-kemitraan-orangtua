<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Survey;
class SurveyController extends Controller {
    public function index(): void {
        $this->requireLogin(); $m=new Survey();
        $this->view('survey/index',['title'=>'Survei Kemitraan','questions'=>$m->questions()]);
    }
    public function save(): void {
        $this->requireLogin(); $this->verifyCsrf();
        $answers=$_POST['answers'] ?? [];
        if (count($answers)!==6) { http_response_code(422); exit('Semua pertanyaan wajib dijawab.'); }
        foreach($answers as $a) if(!in_array($a,['1','2','3','4'],true)) { http_response_code(422); exit('Nilai jawaban tidak valid.'); }
        (new Survey())->save((int)$_SESSION['user']['id'],$answers,trim($_POST['suggestion'] ?? ''));
        $_SESSION['notice']='Jawaban survei berhasil disimpan.';
        $this->redirect('/dashboard');
    }
}
