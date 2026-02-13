<?php

namespace App\Models;

use CodeIgniter\Model;

class BridgingModel extends Model
{
    // Fungsi pembantu untuk mencegah error "Table Not Set"
    private function safeCount($tableName, $where = [])
    {
        if (empty($tableName)) return 0;
        
        // Cek apakah tabel ada di database
        if (!$this->db->tableExists($tableName)) return 0;

        $builder = $this->db->table($tableName);
        if (!empty($where)) {
            foreach ($where as $field => $value) {
                $builder->where($field, $value);
            }
        }
        return $builder->countAllResults();
    }

    public function getSatuSehatSummary()
    {
        $stats = [
            'encounter'   => ['total' => 0, 'sukses' => 0],
            'observation' => ['total' => 0, 'sukses' => 0],
            'clinical'    => ['total' => 0, 'sukses' => 0],
            'medication'  => ['total' => 0, 'sukses' => 0],
        ];

        // 1. Pilar Encounter
        $stats['encounter']['total']  = $this->safeCount('satu_sehat_encounter');
        $stats['encounter']['sukses'] = $this->safeCount('satu_sehat_encounter', ['id_encounter !=' => '']);

        // 2. Pilar Observation (TTV)
        $obs_tables = [
            'satu_sehat_observationttvnadi', 
            'satu_sehat_observationttvtensi', 
            'satu_sehat_observationttvsuhu', 
            'satu_sehat_observationttvrespirasi'
        ];
        foreach ($obs_tables as $table) {
            $stats['observation']['total']  += $this->safeCount($table);
            $stats['observation']['sukses'] += $this->safeCount($table, ['id_observation !=' => '']);
        }

        // 3. Pilar Clinical
        $stats['clinical']['total']  += $this->safeCount('satu_sehat_condition');
        $stats['clinical']['sukses'] += $this->safeCount('satu_sehat_condition', ['id_condition !=' => '']);
        
        $stats['clinical']['total']  += $this->safeCount('satu_sehat_procedure');
        $stats['clinical']['sukses'] += $this->safeCount('satu_sehat_procedure', ['id_procedure !=' => '']);

        // 4. Pilar Farmasi
        $stats['medication']['total']  = $this->safeCount('satu_sehat_medicationrequest');
        $stats['medication']['sukses'] = $this->safeCount('satu_sehat_medicationrequest', ['id_medicationrequest !=' => '']);

        return $stats;
    }

    public function getVclaimStatus()
    {
        $tableName = 'bridging_sep';
        if ($this->db->tableExists($tableName)) {
            $result = $this->db->table($tableName)
                ->selectCount('*', 'total')
                ->where('tglsep', date('Y-m-d'))
                ->get()->getRow();
            return $result ? $result : (object)['total' => 0];
        }
        return (object)['total' => 0];
    }

    public function getAntreanStats()
    {
        $tableName = 'booking_registrasi';
        if ($this->db->tableExists($tableName)) {
            return $this->db->table($tableName)
                ->select('status, count(*) as jumlah')
                ->where('tanggal_booking', date('Y-m-d'))
                ->groupBy('status')
                ->get()->getResultArray();
        }
        return [];
    }

    public function getLisStatus()
    {
        return $this->safeCount('periksa_lab', ['tgl_periksa' => date('Y-m-d')]);
    }
}