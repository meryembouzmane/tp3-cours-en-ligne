<?php
namespace App\Controllers;

use App\Models\Etudiant;
use App\Providers\View;
use App\Providers\Validator;
use App\Providers\Auth;



class EtudiantController {

public function index(): void {
    Auth::session();    
    Auth::privilege([1, 2]);
     $model = new Etudiant();
    $etudiants = $model->select();

    View::render('etudiant/index', ['etudiants' => $etudiants]);
    }

   public function create(): void {
    Auth::session();
    Auth::privilege(1);

    View::render('etudiant/create');    
} 

public function store($data) {
    Auth::session();

    $validator = new Validator;
    $validator->field('nom', $data['nom'])->min(2)->max(45);
    $validator->field('email', $data['email'])->email()->max(100);
    $validator->field('niveau', $data['niveau'])->required()->max(45);

    if ($validator->isSuccess()) {
        $model = new Etudiant;
        $insert = $model->insert($data);

        return View::redirect('etudiant/show?id=' . $insert);
    } else {
        $errors = $validator->getErrors();
        return View::render('etudiant/create', [
            'errors' => $errors,
            'etudiant' => $data
        ]);
    }
}

public function show($data = []): void {
    if (isset($data['id']) && $data['id'] != null) {
        $etudiant = new Etudiant();
        $selecteId = $etudiant->selectId($data['id']);

        if ($selecteId) {
            View::render('etudiant/show', ['etudiant' => $selecteId]);
        } else {
           View::render('error', ['msg' => 'Étudiant introuvable.']);
        }
    } else {
       View::render('error', ['msg' => '404 page non trouvé']);
    }
}

public function edit($data = []) {
    Auth::session();
    Auth::privilege(1);

    if (isset($data['id']) && $data['id'] != null) {
        $etudiant = new Etudiant;
        $selectId = $etudiant->selectId($data['id']);

        if ($selectId) {
            return View::render("etudiant/edit", ['etudiant' => $selectId]);
        } else {
            return View::render('error', ['msg' => "Étudiant introuvable !"]);
        }

    } else {
        return View::render('error', ['msg' => "404 page non trouvée "]);
    }
}
public function update($data=[] , $get=[] ) {
        Auth::session();
        Auth::privilege(1);

    if (isset($get['id']) && $get['id'] != null) {

        $validator = new Validator;
        $validator->field('nom', $data['nom'])->min(2)->max(45);
        $validator->field('email', $data['email'])->email()->max(100);
        $validator->field('niveau', $data['niveau'])->max(45);

        if ($validator->isSuccess()) {
            $etudiant = new Etudiant;
            $etudiant->update($data, $data['id']);
            if ( $etudiant ) {
                return View::redirect('etudiant');
            } else {
                return View::render('error', [
                    'msg' => 'Mise à jour non réussie'
                ]);
            }
        } else {
            $errors = $validator->getErrors();
            return View::render('etudiant/edit', [
                'errors' => $errors,
                'etudiant' => (object)$data
            ]);
        }
    } else {
        return View::render('error', [
            'msg' => '404 page non trouvée'
        ]);
    }
}
 public function delete($data){
      if( Auth::session()){   
        Auth::privilege(1);
        $etudiant = new Etudiant;
        $delete = $etudiant->delete($data['id']);
        if($delete){
            return View::redirect('etudiant');
        }else{
            return View::render('error', ['msg'=>'étudiant non supprimé']);
        }
    }
    }
}

?>