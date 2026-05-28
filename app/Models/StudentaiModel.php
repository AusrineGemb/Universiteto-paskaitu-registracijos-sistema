<?php

namespace App\Models;

use CodeIgniter\Model;

class StudentaiModel extends Model
{
    protected $table      = 'studentai';
    protected $primaryKey = 'studentas_id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;
    protected $allowedFields = ['vardas', 'pavarde', 'el_pastas'];

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];

}
