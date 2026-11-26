<?php

namespace App\Models;

use CodeIgniter\Model;

class EmpruntModel extends Model
{
    protected $table            = 'emprunts';
    protected $primaryKey       = 'id_emprunt';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [
        'id_livre', 
        'id_membre', 
        'id_employe', 
        'date_emprunt', 
        'date_retour_prevue', 
        'date_retour_effective'
    ];
}