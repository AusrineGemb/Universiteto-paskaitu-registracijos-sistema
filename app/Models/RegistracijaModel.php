<?php

namespace App\Models;

use CodeIgniter\Model;

class RegistracijaModel extends Model
{
    protected $table      = 'registracija';
    protected $primaryKey = 'registracija_id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;
    protected $allowedFields = ['studentas_id', 'paskaita_id','semestras','metai'];

    protected $createdField = 'registracijos_data';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];

     public function getRegistracijos()
    {
        return $this->select('
                registracija.*,
                studentai.vardas AS studento_vardas,
                studentai.pavarde AS studento_pavarde,
                paskaitos.pavadinimas AS paskaitos_pavadinimas
            ')
            ->join('studentai', 'studentai.studentas_id = registracija.studentas_id', 'left')
            ->join('paskaitos', 'paskaitos.paskaita_id = registracija.paskaita_id', 'left')
            ->findAll();
    }

}
