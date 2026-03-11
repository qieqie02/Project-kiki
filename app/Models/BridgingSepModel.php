<?php

namespace App\Models;

use CodeIgniter\Model;

class BridgingSepModel extends Model
{
    protected $table      = 'bridging_sep';
    protected $primaryKey = 'no_sep';
    protected $allowedFields = ['no_rawat'];

    public function getDetailSep($no_sep)
    {
        return $this->where('no_sep', $no_sep)->first();
    }
}