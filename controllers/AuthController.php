<?php
namespace App\Controllers;

use App\Providers\View;
use App\Providers\Validator;
use App\Models\Utilisateur;


class AuthController {

    public function create(){
            return View::render('auth/create');
    }

    public function store($data){ 
        $validator = new Validator;
        $validator->field('motdepasse', $data['motdepasse'])->required()->min(6)->max(20);
        $validator->field('email', $data['email'])->required()->max(50)->email();
         if($validator->isSuccess()){
            
            $user = new Utilisateur;
            $checkuser = $user->checkUser($data['email'], $data['motdepasse']);
            if($checkuser){
               return View::redirect('etudiant');
            }else{
                $errors['message'] = "les identifiants sont incorrects";
                return view::render('auth/create', ['errors'=>$errors, 'utilisateur' =>$data]); 
            }

         }else{
            $errors = $validator->getErrors();
            return view::render('auth/create', ['errors'=>$errors, 'utilisateur' =>$data]);
         }

    }

    public function delete(){
        session_destroy();
        return View::redirect('auth/create');
    }
}
?>