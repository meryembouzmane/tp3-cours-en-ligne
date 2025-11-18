<?php
namespace App\Controllers;

use App\Providers\View;
use App\Models\Galerie;
use App\Providers\Auth;

class GalerieController
{
   
    public function index()
    {
        $galerie = new Galerie();
        $images = $galerie->select('date_creation', 'DESC');

        return View::render('galerie/index', ['images' => $images]);
    }
    public function create()
    {
        return View::render('galerie/create');
    }

    public function store($data)
    {
        if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
            $fileTmp = $_FILES['image']['tmp_name'];
            $fileName = basename($_FILES['image']['name']);
            $fileType = mime_content_type($fileTmp);
            $fileSize = $_FILES['image']['size'];

            $allowedTypes = ['image/jpeg', 'image/png', 'image/gif', 'image/webp'];
            if (!in_array($fileType, $allowedTypes)) {
                return View::render('galerie/create', ['error' => 'Format d’image non autorisé.']);
            }

            $newName = uniqid() . '-' . $fileName;
            $destination = 'public/img/galerie/' . $newName;

            if (move_uploaded_file($fileTmp, $destination)) {
                
                $galerie = new Galerie();
                $insert = $galerie->insert([
                    'titre' => $data['titre'],
                    'fichier' => $newName,
                    'date_creation' => date('Y-m-d H:i:s'),
                ]);

                if ($insert) {
                    return View::redirect('galerie'); 
                } else {
                    return View::render('galerie/create', ['error' => 'Erreur lors de l\'enregistrement.']);
                }
            } else {
                return View::render('galerie/create', ['error' => 'Erreur lors du déplacement du fichier.']);
            }
        } else {
            return View::render('galerie/create', ['error' => 'Aucun fichier sélectionné.']);
        }
    }
}
