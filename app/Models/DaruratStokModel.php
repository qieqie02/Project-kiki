<?php

namespace App\Models;

use CodeIgniter\Model;

class DaruratStokModel extends Model
{
    // Mengambil daftar Depo/Bangsal untuk dropdown filter
    public function getDaftarDepo()
    {
        return $this->db->table('bangsal')
            ->where('status', '1')
            ->orderBy('nm_bangsal', 'ASC')
            ->get()->getResultArray();
    }

    public function getDaruratStok($keyword = null, $kd_bangsal = null)
    {
        $builder = $this->db->table('databarang');
        $builder->select('
            databarang.kode_brng, 
            databarang.nama_brng, 
            kodesatuan.satuan, 
            jenis.nama as jenis_nama, 
            databarang.stokminimal, 
            IFNULL(SUM(gudangbarang.stok), 0) as stok_saat_ini
        ');
        $builder->join('kodesatuan', 'databarang.kode_sat = kodesatuan.kode_sat', 'left');
        $builder->join('jenis', 'databarang.kdjns = jenis.kdjns', 'left');
        $builder->join('gudangbarang', 'databarang.kode_brng = gudangbarang.kode_brng', 'left');
        $builder->join('bangsal', 'gudangbarang.kd_bangsal = bangsal.kd_bangsal', 'left');

        $builder->where('databarang.status', '1');
        $builder->where('bangsal.status', '1');

        // Filter berdasarkan Depo tertentu jika dipilih
        if (!empty($kd_bangsal)) {
            $builder->where('gudangbarang.kd_bangsal', $kd_bangsal);
        }

        if (!empty($keyword)) {
            $builder->groupStart()
                ->like('databarang.kode_brng', $keyword)
                ->orLike('databarang.nama_brng', $keyword)
            ->groupEnd();
        }

        $builder->groupBy('databarang.kode_brng');
        $builder->having('stok_saat_ini <= databarang.stokminimal');
        $builder->orderBy('databarang.nama_brng', 'ASC');

        return $builder->get()->getResultArray();
    }
}