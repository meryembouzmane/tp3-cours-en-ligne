<?php 
namespace App\Controllers;

use App\Models\Formateur;
use App\Providers\View;
use App\Providers\Auth;
class FormateurController {
public function index(): void {
    Auth::session();    
    Auth::privilege([1, 2]);
    
    $model = new Formateur();
    $formateurs = $model->select();

    View::render('formateur/index', ['formateurs' => $formateurs]);
    }
}
?>