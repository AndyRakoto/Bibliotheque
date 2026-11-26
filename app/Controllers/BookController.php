<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\BookModel;
use App\Models\EmployeModel;
use App\Models\EmpruntModel;
use CodeIgniter\HTTP\ResponseInterface;

class BookController extends BaseController
{
    public function index()
{
    $bookModel    = new BookModel();
    $empruntModel = new EmpruntModel();
    $emprunts = $empruntModel->findAll();
    $dateActuelle = date('Y-m-d');

    foreach ($emprunts as $emprunt) {
        $estPasRendu = empty($emprunt['date_retour_effective']) || $emprunt['date_retour_effective'] == '0000-00-00';

        if ($estPasRendu) {
            if ($dateActuelle > $emprunt['date_retour_prevue']) {
                $bookModel->update($emprunt['id_livre'], ['etat' => 'perdu']);
            }
        }
    }
    $data['Livres'] = $bookModel->findAll();
    return view('livres/affichage', $data);
}
    public function Inserer()
    {
       $EmployeModel =new EmployeModel();
       $data = [
        'employe'=>$EmployeModel->findAll()
       ];
       return view('livres/insertion',$data);
    }

    public function TraiterInsertion()
    {
        $bookModel = new BookModel();

        $data = [
            'titre'      => $this->request->getPost('titre'),
            'auteur'     => $this->request->getPost('auteur'),
            'editeur'    => $this->request->getPost('editeur'),
            'date_ajout' => date('Y-m-d H:i:s'), // Date système automatique
            'etat'       => $this->request->getPost('etat'),
            'id_employe' => $this->request->getPost('id_employe')
        ];

        $bookModel->insert($data);
        return redirect()->to('/livres/')->with('success', 'Livre ajouté avec succès');
    }
    public function modifier($id)
    {
       $bookModel =new BookModel();
       $data = [
        'book'=>$bookModel->find($id)
       ];
       return view('livres/modification',$data);
    }
    public function TraiterModification($id)
    {
     $bookModel =new bookModel(); 
     $data = [
            'titre'      => $this->request->getPost('titre'),
            'auteur'     => $this->request->getPost('auteur'),
            'editeur'    => $this->request->getPost('editeur'),
            'etat'       => $this->request->getPost('etat')
        ];
     $bookModel->update($id,$data);
     return redirect()->to('livres/')-> with('success','Livre modifié avec succès');

    }
    public function supprimer($id)
    {
       $bookModel =new BookModel();
       $data = [
        'book'=>$bookModel->find($id)
       ];
       $bookModel->delete($id);
       return redirect()->to('livres/')-> with('success','Livre supprimé avec succès');
    }


}