<?php
namespace App\Controllers;

use App\Models\Utilisateur;
use App\Providers\View;
use App\Models\Privilege;
use App\Providers\Validator;
use App\Providers\Auth;

class UtilisateurController {

    public function __construct(){
        Auth::session();
        Auth::privilege(1);
    }
    public function create(){
        $privilege = new Privilege;
        $privileges = $privilege->select('privilege');
        return View::render('utilisateur/create', ['privileges' => $privileges]);
    }

    public function store($data){
        $data['id_privilege'] = (int) $data['id_privilege'];
        $validator = new Validator;
        $validator->field('id_privilege', $data['id_privilege'])->required()->min(1);
        $validator->field('nom_utilisateur', $data['nom_utilisateur'])->required()->min(2)->max(50);
        $validator->field('motdepasse', $data['motdepasse'])->required()->min(6)->max(20);
        $validator->field('email', $data['email'])->required()->max(50)->email()->unique('utilisateur');
        $validator->field('id_privilege', $data['id_privilege'])->required()->int();
      
        if($validator->isSuccess()){
            $utilisateur = new Utilisateur();
            $data['motdepasse'] = $utilisateur->hashPassword($data['motdepasse']);
           $insert = $utilisateur->insert($data);
           if($insert){
                return view::redirect('auth/create');
           }else{
                return view::render('error');
           }

        }else{
            $errors = $validator->getErrors();
            $privilege = new Privilege;
            $privileges = $privilege->select('privilege');
            return view::render('utilisateur/create', ['errors'=>$errors, 'privileges' => $privileges, 'utilisateur' =>$data]);
        }
    }
}

?>