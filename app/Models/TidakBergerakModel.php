<?php

namespace App\Models;

use CodeIgniter\Model;

class TidakBergerakModel extends Model
{
    public function getDaftarDepo()
    {
        return $this->db->table('bangsal')->where('status', '1')->orderBy('nm_bangsal', 'ASC')->get()->getResultArray();
    }

    public function getDeadStock($bulan = 1, $kd_bangsal = null, $keyword = null)
    {
        $builder = $this->db->table('databarang d');
        
        // Subquery untuk mendapatkan tanggal terakhir transaksi tiap barang
        $subQueryTgl = $this->db->table('riwayat_barang_medis')
            ->select('kode_brng, MAX(tanggal) as tgl_terakhir')
            ->where('posisi !=', 'Opname')
            ->groupBy('kode_brng');

        $builder->select('
            d.kode_brng, 
            d.nama_brng, 
            s.satuan, 
            j.nama as jenis_nama, 
            d.h_beli as harga, 
            SUM(g.stok) as stok_sekarang,
            (SUM(g.stok) * d.h_beli) as nilai_aset,
            lt.tgl_terakhir
        ');
        
        $builder->join('kodesatuan s', 'd.kode_sat = s.kode_sat', 'left');
        $builder->join('jenis j', 'd.kdjns = j.kdjns', 'left');
        $builder->join('gudangbarang g', 'd.kode_brng = g.kode_brng', 'inner');
        $builder->join('bangsal b', 'g.kd_bangsal = b.kd_bangsal', 'inner');
        
        // Join ke subquery tanggal terakhir
        $builder->join('(' . $subQueryTgl->getCompiledSelect() . ') lt', 'd.kode_brng = lt.kode_brng', 'left');

        $builder->where('d.status', '1');
        $builder->where('b.status', '1');

        // Filter Depo
        if (!empty($kd_bangsal)) {
            $builder->where('g.kd_bangsal', $kd_bangsal);
        }

        // Filter Pencarian
        if (!empty($keyword)) {
            $builder->groupStart()
                ->like('d.kode_brng', $keyword)
                ->orLike('d.nama_brng', $keyword)
            ->groupEnd();
        }

        // LOGIKA DEAD STOCK: 
        // 1. Tgl terakhir lebih lama dari batas bulan yang dipilih
        // 2. ATAU tidak pernah ada riwayat transaksi sama sekali (NULL)
        $builder->groupStart()
            ->where('lt.tgl_terakhir <', "SUBDATE(CURDATE(), INTERVAL $bulan MONTH)", false)
            ->orWhere('lt.tgl_terakhir IS NULL')
        ->groupEnd();

        $builder->groupBy('d.kode_brng');
        $builder->having('stok_sekarang > 0'); 
        $builder->orderBy('lt.tgl_terakhir', 'ASC'); // Yang paling lama mengendap di atas

        return $builder->get()->getResultArray();
    }
}