<?php

namespace App\Controllers;

use App\Models\Journal;
use App\Providers\View;
use App\Providers\Auth;

class JournalController {
    public function index() {
        Auth::session();
        Auth::privilege(1); 

        $journal = new Journal();
        $journaux = $journal->select('date_visite', 'DESC');

        return View::render('journal/index', ['journaux' => $journaux]);
    }
}
?>