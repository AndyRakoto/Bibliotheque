<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\MembreModel;

class MembreController extends BaseController
{
    // Afficher la liste des membres
    public function index()
    {
        $membreModel = new MembreModel();
        $data['membres'] = $membreModel->findAll();

        return view('Membres/Affichage', $data);
    }

    // Afficher le formulaire d'ajout
    public function ajouter()
    {
        return view('Membres/Insertion');
    }

    // Traiter l'insertion dans la BDD
    public function insertion()
    {
        $membreModel = new MembreModel();

        $data = [
            'nom'           => $this->request->getPost('nom'),
            'prenom'        => $this->request->getPost('prenom'),
            'num_telephone' => $this->request->getPost('num_telephone'),
            'adresse'       => $this->request->getPost('adresse')
        ];

        $membreModel->insert($data);

        return redirect()->to('Membres')->with('success', 'Membre ajouté avec succès');
    }

    // Afficher le formulaire de modification avec les données actuelles
    public function modifier($id)
    {
        $membreModel = new MembreModel();
        $data['membre'] = $membreModel->find($id);

        return view('Membres/modification', $data);
    }

    // Traiter la modification
    public function TraiterModification($id)
    {
        $membreModel = new MembreModel();

        $data = [
            'nom'           => $this->request->getPost('nom'),
            'prenom'        => $this->request->getPost('prenom'),
            'num_telephone' => $this->request->getPost('num_telephone'),
            'adresse'       => $this->request->getPost('adresse')
        ];

        $membreModel->update($id, $data);

        return redirect()->to('Membres')->with('success', 'Membre modifié avec succès');
    }

    // Supprimer un membre
    public function supprimer($id)
    {
        $membreModel = new MembreModel();
        $membreModel->delete($id);

        return redirect()->to('Membres')->with('success', 'Membre supprimé avec succès');
    }
}