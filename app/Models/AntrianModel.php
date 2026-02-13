<?php

namespace App\Models;

use CodeIgniter\Model;

class AntrianModel extends Model
{
    protected $DBGroup          = 'antrian'; 
    protected $table            = 'datantrian';

    public function getAntrianTerbaru()
    {
        return $this->db->query("
            SELECT TOP 9 loket, noantrian, tglpel 
            FROM datantrian 
            WHERE tglpel IS NOT NULL 
            AND CONVERT(VARCHAR(10), tglpel, 120) = CONVERT(VARCHAR(10), GETDATE(), 120)
            ORDER BY tglpel DESC
        ")->getResultArray();
    }

    public function getSisaAntrian()
    {
        $query = $this->db->query("
            SELECT COUNT(*) as total 
            FROM datantrian 
            WHERE CONVERT(VARCHAR(10), tglantri, 120) = CONVERT(VARCHAR(10), GETDATE(), 120)
            AND (tglpel IS NULL OR tglpel = '')
        ")->getRow();
        
        return $query ? $query->total : 0;
    }
}