<?php

namespace App\Models;

use CodeIgniter\Model;

class PaskaitosModel extends Model
{
    protected $table      = 'paskaitos';
    protected $primaryKey = 'paskaita_id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;
    protected $allowedFields = ['pavadinimas', 'kreditai', 'destytojas_id'];

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];

    public function getPaskaitosSuDestytojais()
    {
        return $this->select('paskaitos.*, destytojai.vardas, destytojai.pavarde')
                    ->join('destytojai', 'destytojai.destytojas_id = paskaitos.destytojas_id', 'left')
                    ->findAll();
    }


}

