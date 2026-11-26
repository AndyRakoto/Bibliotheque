<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EmployeModel;
use CodeIgniter\HTTP\ResponseInterface;

class EmployeController extends BaseController
{
    public function index()
    {
        $EmployeModel = new EmployeModel();
        $data = [
            'Employe' => $EmployeModel->findAll()
        ];
        return view('Employes/affichage',$data);
    }
    public function modification($id)
    {
        $EmployeModel = new EmployeModel();
        $data = [
            'Employe' => $EmployeModel->find($id)
        ];
        return view('Employes/modification',$data);
    }
    public function Traitermodification($id)
    {
        $EmployeModel = new EmployeModel();
        $data = [
            'nom'=> $this->request->getPost('nom'),
            'prenom'=> $this->request->getPost('prenom'),
            'adresse'=> $this->request->getPost('adresse'),
            'num_telephone'=> $this->request->getPost('numero'),
            'heure_debut'=> $this->request->getPost('heure_debut'),
            'heure_fin'=> $this->request->getPost('heure_fin'),
            'jour_travail'=> $this->request->getPost('travail')
        ];
        $EmployeModel->update($id,$data);
        return redirect()->to('Employes')->with('success','Employe modifié avec succès');

    }
    public function suppression($id)
    {
        $EmployeModel = new EmployeModel();
        $EmployeModel->delete($id);
       return redirect()->to('Employes')-> with('success','Employe supprimé avec succès');
    }
    public function inserer()
    {
        $EmployeModel = new EmployeModel();
        $data = [
            'employe'=> $EmployeModel->findAll()
            ];
        return view('Employes/Ajouter',$data);
    }
    public function TraiterInsertion()
    {
        $EmployeModel = new EmployeModel();
        $data = [
            'nom' => $this->request->getPost('nom'),
            'prenom' => $this->request-> getPost('prenom'),
            'num_telephone' => $this->request->getPost('numero'),
            'adresse' => $this->request->getPost('adresse'),
            'heure_debut' => $this->request->getPost('heure_debut'),
            'heure_fin' => $this->request->getPost('heure_fin'),
            'jours_travail' => $this->request->getPost('jours'),
        ];
        $EmployeModel->insert($data);
        return redirect()->to('Employes')->with('success','Employe ajouté avec succès');
    }
}