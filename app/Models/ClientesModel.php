<?php

namespace App\Models;
use CodeIgniter\Model;

class ClientesModel extends Model {
    protected $table = 'clientes';


    function get_all(): array {
        return $this->orderBy('nombres')->findAll();
    }
    
}