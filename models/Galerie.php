<?php
namespace App\Models;

use App\Models\CRUD;

class Galerie extends CRUD {
    protected string $table = "galerie"; 
    protected string $primaryKey = "id"; 
    protected array $fillable = ['titre', 'fichier', 'date_creation']; 
}
?>