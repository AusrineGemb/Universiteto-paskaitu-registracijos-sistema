<?php

namespace App\Models;

use CodeIgniter\Model;

class DestytojaiModel extends Model
{
    protected $table      = 'destytojai';
    protected $primaryKey = 'destytojas_id';
    protected $returnType     = 'object';
    protected $useSoftDeletes = true;
    protected $allowedFields = ['vardas', 'pavarde', 'el_pastas'];

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];

}
