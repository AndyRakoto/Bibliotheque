<?php

namespace App\Controllers;

use App\Models\EmpruntModel;
use App\Models\BookModel;
use App\Models\MembreModel;
use App\Models\EmployeModel;

class EmpruntController extends BaseController
{
    // Afficher la liste des emprunts
    public function index()
    {
        $empruntModel = new EmpruntModel();
        $data['emprunts'] = $empruntModel->findAll();

        return view('Emprunt/Affichage', $data);
    }

    // Afficher le formulaire d'ajout (nécessite de passer les listes de livres, membres et employés pour les selects)
    public function ajouter()
    {
        $bookModel   = new BookModel();
        $membreModel = new MembreModel();
        $employeModel= new EmployeModel();

        $data['livres']   = $bookModel->findAll();
        $data['membres']  = $membreModel->findAll();
        $data['employes'] = $employeModel->findAll();

        return view('Emprunt/Insertion', $data);
    }

    // Traiter l'insertion d'un emprunt
    public function insertion()
    {
        $empruntModel = new EmpruntModel();
        $LivreModel = new BookModel();

        $data = [
            'id_livre'            => $this->request->getPost('id_livre'),
            'id_membre'           => $this->request->getPost('id_membre'),
            'id_employe'          => $this->request->getPost('id_employe'),
            'date_emprunt'        => $this->request->getPost('date_emprunt'),
            'date_retour_prevue'  => $this->request->getPost('date_retour_prevue'),
            'date_retour_effective' => $this->request->getPost('date_retour_effective')
        ];

        $empruntModel->insert($data);
        $LivreModel->update($data['id_livre'],['etat'=> "emprunte"]);
        return redirect()->to('Emprunts')->with('success', 'Emprunt enregistré avec succès');
    }

    // Afficher le formulaire de modification
    public function modifier($id)
    {
        $empruntModel = new EmpruntModel();
        $bookModel    = new BookModel();
        $membreModel  = new MembreModel();
        $employeModel = new EmployeModel();

        $data['emprunt']  = $empruntModel->find($id);
        $data['livres']   = $bookModel->findAll();
        $data['membres']  = $membreModel->findAll();
        $data['employes'] = $employeModel->findAll();

        return view('Emprunt/modification', $data);
    }

    // Traiter la modification
    public function TraiterModification($id)
    {
        $empruntModel = new EmpruntModel();

        $data = [
            'id_livre'            => $this->request->getPost('id_livre'),
            'id_membre'           => $this->request->getPost('id_membre'),
            'id_employe'          => $this->request->getPost('id_employe'),
            'date_emprunt'        => $this->request->getPost('date_emprunt'),
            'date_retour_prevue'  => $this->request->getPost('date_retour_prevue'),
            'date_retour_effective' => $this->request->getPost('date_retour_effective')
        ];

        $empruntModel->update($id, $data);

        return redirect()->to('Emprunts')->with('success', 'Emprunt modifié avec succès');
    }

    // Supprimer un emprunt
    public function supprimer($id)
    {
        $empruntModel = new EmpruntModel();
        $LivreModel = new BookModel();
        $data =
        [
            'Livres'=> $empruntModel->find($id)
        ]; 
        $data2 = $data['Livres']['id_livre'];
        $LivreModel->update($data2,['etat'=> "disponible"]);
        $empruntModel->delete($id);
        
        return redirect()->to('Emprunts')->with('success', 'Emprunt supprimé avec succès');
    }
}