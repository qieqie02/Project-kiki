<?php
namespace App\Models;
use CodeIgniter\Model;

class GajiModel extends Model {
    protected $table = 'pembayaran_jasa';
    protected $primaryKey = 'id';
    protected $allowedFields = [
        'nomor_rekening', 'periode_bulan', 'jasa_bruto', 'pajak_pph21', 'pot_bank_bjb', 
        'pot_koperasi', 'pot_lainnya', 'pot_bendahara', 'sharing_penerimaan', 
        'pot_lkm', 'pot_ambulance', 'pot_kas_idi', 'pot_bpjs_1persen', 
        'pot_bpr_lpk', 'jasa_diambil', 'total_potongan', 'jumlah_bersih', 'keterangan', 'is_email_sent'
    ];

    public function getGajiLengkap($periode = null, $kategori = null) {
        $builder = $this->db->table($this->table);
        $builder->select('pembayaran_jasa.*, pegawai_jasa.nama_pegawai, pegawai_jasa.email, pegawai_jasa.nama_bank, pegawai_jasa.golongan_status, pegawai_jasa.kategori_staf');
        // JOIN menggunakan nomor_rekening
        $builder->join('pegawai_jasa', 'pegawai_jasa.nomor_rekening = pembayaran_jasa.nomor_rekening');
        
        if ($periode) $builder->where('pembayaran_jasa.periode_bulan', $periode);
        if ($kategori) $builder->where('pegawai_jasa.kategori_staf', $kategori);

        return $builder->get()->getResultArray();
    }

    public function getGajiLengkapByID($id) {
        return $this->db->table($this->table)
            ->select('pembayaran_jasa.*, pegawai_jasa.nama_pegawai, pegawai_jasa.email, pegawai_jasa.nama_bank, pegawai_jasa.golongan_status, pegawai_jasa.kategori_staf')
            ->join('pegawai_jasa', 'pegawai_jasa.nomor_rekening = pembayaran_jasa.nomor_rekening')
            ->where('pembayaran_jasa.id', $id)
            ->get()->getRowArray();
    }
}