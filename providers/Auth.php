<?php
namespace App\Providers;
use App\Providers\Views;

class Auth {
    static public function session(){
         if(isset($_SESSION['fingerPrint']) && $_SESSION['fingerPrint'] == md5($_SERVER['HTTP_USER_AGENT'].$_SERVER['REMOTE_ADDR'])){
            return true;
        }else{
            return View::redirect('auth/create');
         }
    }

    static public function privilege($id){
        if (is_array($id)) {
        if (in_array($_SESSION['privilege_id'], $id)) {
            return true;
        } else {
            return View::redirect('auth/create');
        }
    }
        if($_SESSION['privilege_id'] == $id){
            return TRUE;
        }else{
            return View::redirect('auth/create');
        }
        
    }
}