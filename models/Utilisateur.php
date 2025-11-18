<?php
namespace App\Models;
use App\Models\CRUD;

class Utilisateur extends CRUD{
    protected string $table = "utilisateur";
    protected string $primaryKey = "id";
    protected array $fillable = ['nom_utilisateur', 'motdepasse', 'email', 'id_privilege']; 

    public function hashPassword($password, $cost= 10){
         $options = [ 
            'cost' => $cost
        ];

        return password_hash($password, PASSWORD_BCRYPT, $options);
    }

       public function checkUser($email, $motdepasse){
        $user= $this->unique('email', $email);
        if($user){
            if(password_verify($motdepasse, $user['motdepasse'])){
                session_regenerate_id();
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['user_name'] = $user['nom_utilisateur'];
                $_SESSION['privilege_id'] = $user['id_privilege'];
                $_SESSION['fingerPrint'] = md5($_SERVER['HTTP_USER_AGENT'].$_SERVER['REMOTE_ADDR']);
                return true;
            }else{
                return false;
            }
        }else{
            return false;
        }
    }
}

?>