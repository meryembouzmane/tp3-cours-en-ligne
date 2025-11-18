<?php
namespace App\Models;

use App\Models\CRUD;

class Journal extends CRUD {
    protected string $table = "journal";
    protected string $primaryKey = "id";
    protected array $fillable = ['nom_utilisateur', 'adresse_ip', 'url_visite', 'date_visite'];
}
?>