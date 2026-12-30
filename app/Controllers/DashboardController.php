<?php
namespace App\Controllers;
use App\Core\Controller;
use App\Models\Student;
use App\Models\Survey;
class DashboardController extends Controller {
    public function index(): void {
        $this->requireLogin();
        $this->view('dashboard',['title'=>'Dashboard','studentCount'=>(new Student())->count(),'surveyCount'=>(new Survey())->count()]);
    }
}
