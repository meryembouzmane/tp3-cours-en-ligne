<?php 
namespace App\Controllers;

use App\Models\Cours;
use App\Models\Formateur;
use App\Providers\View;
use App\Providers\Auth;

class CoursController {
public function index(): void {
    $model = new Cours();
    $cours = $model->select();

    $formateurModel = new Formateur();
    foreach ($cours as &$c) {
        $formateur = $formateurModel->selectId($c['formateur_id']);
        $c['formateur'] = $formateur; 
    }
    
     View::render('cours/index', ['cours' => $cours]);
}
}
?>