<?php 
namespace App\Controllers;

use App\Models\Inscription;
use App\Models\Etudiant;
use App\Models\Cours;
use App\Providers\View;
use App\Providers\Auth;


class InscriptionController {
    public function index(): void {
        Auth::session();    
        Auth::privilege([1, 2]);
        
        $model = new Inscription();
        $inscriptions = $model->select();

        $etudiantModel = new Etudiant();
        $coursModel = new Cours();

        foreach ($inscriptions as &$inscription) {
            $etudiant = $etudiantModel->selectId($inscription['etudiant_id']);
            $cours = $coursModel->selectId($inscription['cours_id']);
            $inscription['etudiant'] = $etudiant;
            $inscription['cours'] = $cours;
        }

        View::render('inscription/index', ['inscriptions' => $inscriptions]);
    }
}
?>