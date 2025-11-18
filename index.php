<?php

use App\Models\Journal;

session_start();
// Print_r($_SESSION);

require_once 'vendor/autoload.php';
require_once 'config.php';
require_once 'routes/web.php';

$journal = new Journal();

$journal->insert([
    'nom_utilisateur' => $_SESSION['user_name'] ?? 'visiteur',
    'adresse_ip'      => $_SERVER['REMOTE_ADDR'],
    'url_visite'      => $_SERVER['REQUEST_URI'],
    'date_visite'     => date('Y-m-d H:i:s')
]);

?>