<?php

use App\Routes\Route;
use App\Controllers\HomeController;
use App\Controllers\EtudiantController;
use App\Controllers\FormateurController;
use App\Controllers\CoursController;    
use App\Controllers\InscriptionController;
use App\Controllers\UtilisateurController;
use App\Controllers\AuthController;
use App\Controllers\JournalController;

Route::get('/', 'HomeController@index');
Route::get('/home', 'HomeController@index');


Route::get('/etudiant', 'EtudiantController@index');
Route::get('/formateur', 'FormateurController@index');
Route::get('/cours', 'CoursController@index');
Route::get('/inscription', 'InscriptionController@index');
Route::get('/etudiant/create', 'EtudiantController@create');
Route::post('/etudiant/store', 'EtudiantController@store');
Route::get('/etudiant/show', 'EtudiantController@show');
Route::get('/etudiant/edit', 'EtudiantController@edit');
Route::post('/etudiant/edit', 'EtudiantController@update');
Route::post('/etudiant/delete', 'EtudiantController@delete');

Route::get('/utilisateur/create', 'UtilisateurController@create');
Route::post('/utilisateur/store', 'UtilisateurController@store');

Route::get('/auth/create', 'AuthController@create');
Route::post('/auth/create', 'AuthController@store');
Route::get('/auth/delete', 'AuthController@delete');

Route::get('/journal', 'JournalController@index');

Route::get('/galerie', 'GalerieController@index');
Route::get('/galerie/create', 'GalerieController@create');
Route::post('/galerie/store', 'GalerieController@store');


Route::dispatch();