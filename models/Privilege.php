<?php
namespace App\Models;
use App\Models\CRUD;

class Privilege extends CRUD{
    protected string $table = "privilege";
    protected string $primaryKey = "id";
}

?>