<?php

namespace App\Models;

use CodeIgniter\Model;

class MembreModel extends Model
{
    protected $table            = 'membres';
    protected $primaryKey       = 'id_membre';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = ['nom','prenom','num_telephone','adresse','date_ajout'];
}
