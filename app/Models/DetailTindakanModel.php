<?php

namespace App\Models;

use CodeIgniter\Model;

class DetailTindakanModel extends Model
{
    protected $db;

    public function __construct()
    {
        $this->db = \Config\Database::connect();
    }

    // Helper untuk filter Status Bayar
    private function getStatusQuery($status)
    {
        if ($status == 'Piutang Belum Lunas') {
            return " AND reg_periksa.status_bayar='Sudah Bayar' AND piutang_pasien.status='Belum Lunas' ";
        } elseif ($status == 'Piutang Sudah Lunas') {
            return " AND reg_periksa.status_bayar='Sudah Bayar' AND piutang_pasien.status='Lunas' ";
        } elseif ($status == 'Sudah Bayar Non Piutang') {
            return " AND reg_periksa.status_bayar='Sudah Bayar' AND reg_periksa.no_rawat NOT IN (SELECT no_rawat FROM piutang_pasien) ";
        } elseif ($status == 'Belum Terclosing Kasir') {
            return " AND reg_periksa.status_bayar='Belum Bayar' ";
        }
        return "";
    }

    private function getPiutangJoin($status) {
        if ($status == 'Piutang Belum Lunas' || $status == 'Piutang Sudah Lunas') {
            return " INNER JOIN piutang_pasien ON reg_periksa.no_rawat = piutang_pasien.no_rawat ";
        }
        return "";
    }

    // Helper untuk filter Dokter, Poli, Penjab
    // Parameter kolom disesuaikan dengan nama kolom di tabel masing-masing query
    private function getAdditionalFilter($filter, $colDokter, $colPoli, $colPenjab)
    {
        $sql = "";
        if (!empty($filter['dokter'])) {
            $d = $this->db->escapeLikeString($filter['dokter']);
            $sql .= " AND $colDokter LIKE '%$d%' ";
        }
        if (!empty($filter['poli'])) {
            $p = $this->db->escapeLikeString($filter['poli']);
            $sql .= " AND $colPoli LIKE '%$p%' ";
        }
        if (!empty($filter['penjab'])) {
            $pj = $this->db->escapeLikeString($filter['penjab']);
            $sql .= " AND $colPenjab LIKE '%$pj%' ";
        }
        return $sql;
    }

    // 1. RALAN DOKTER & PARAMEDIS
    public function getRalanDokterParamedis($tgl1, $tgl2, $status, $keyword, $filter)
    {
        $statusSql = $this->getStatusQuery($status);
        $piutangJoin = $this->getPiutangJoin($status);
        $filterSql = $this->getAdditionalFilter($filter, 'dokter.nm_dokter', 'poliklinik.nm_poli', 'penjab.png_jawab');
        $k = $this->db->escapeLikeString($keyword);

        $sql = "SELECT rawat_jl_drpr.no_rawat, reg_periksa.no_rkm_medis, pasien.nm_pasien, 
                rawat_jl_drpr.kd_jenis_prw, jns_perawatan.nm_perawatan, 
                rawat_jl_drpr.kd_dokter, dokter.nm_dokter, rawat_jl_drpr.nip, petugas.nama, 
                rawat_jl_drpr.tgl_perawatan, rawat_jl_drpr.jam_rawat, penjab.png_jawab, poliklinik.nm_poli,
                rawat_jl_drpr.material, rawat_jl_drpr.bhp, rawat_jl_drpr.tarif_tindakandr, 
                rawat_jl_drpr.tarif_tindakanpr, rawat_jl_drpr.kso, rawat_jl_drpr.menejemen, rawat_jl_drpr.biaya_rawat
                FROM rawat_jl_drpr
                INNER JOIN reg_periksa ON rawat_jl_drpr.no_rawat=reg_periksa.no_rawat
                INNER JOIN pasien ON reg_periksa.no_rkm_medis=pasien.no_rkm_medis
                INNER JOIN jns_perawatan ON rawat_jl_drpr.kd_jenis_prw=jns_perawatan.kd_jenis_prw
                INNER JOIN dokter ON rawat_jl_drpr.kd_dokter=dokter.kd_dokter
                INNER JOIN petugas ON rawat_jl_drpr.nip=petugas.nip
                INNER JOIN poliklinik ON reg_periksa.kd_poli=poliklinik.kd_poli
                INNER JOIN penjab ON reg_periksa.kd_pj=penjab.kd_pj
                $piutangJoin
                WHERE CONCAT(rawat_jl_drpr.tgl_perawatan,' ',rawat_jl_drpr.jam_rawat) BETWEEN '$tgl1' AND '$tgl2'
                $statusSql
                $filterSql
                AND (
                    rawat_jl_drpr.no_rawat LIKE '%$k%' OR 
                    reg_periksa.no_rkm_medis LIKE '%$k%' OR 
                    pasien.nm_pasien LIKE '%$k%' OR
                    dokter.nm_dokter LIKE '%$k%' OR
                    petugas.nama LIKE '%$k%' OR
                    jns_perawatan.nm_perawatan LIKE '%$k%'
                )
                ORDER BY rawat_jl_drpr.tgl_perawatan DESC, rawat_jl_drpr.jam_rawat DESC";

        return $this->db->query($sql)->getResultArray();
    }

    // 2. OPERASI
    public function getOperasi($tgl1, $tgl2, $status, $keyword, $filter)
    {
        $statusSql = $this->getStatusQuery($status);
        $piutangJoin = $this->getPiutangJoin($status);
        // Note: Operasi tidak punya join langsung ke tabel poliklinik di query utama, melainkan subquery.
        // Filter Poli mungkin tidak akurat jika pakai subquery, tapi kita coba filter berdasarkan string hasil subquery 'ruangan' nanti di PHP atau abaikan di SQL jika kompleks.
        // Di sini saya filter poli berdasarkan reg_periksa -> poliklinik (karena Ralan biasanya ada poli)
        // Filter Dokter pakai Operator 1
        
        $filterSql = "";
        if (!empty($filter['dokter'])) {
            $d = $this->db->escapeLikeString($filter['dokter']);
            $filterSql .= " AND operator1.nm_dokter LIKE '%$d%' ";
        }
        if (!empty($filter['penjab'])) {
            $pj = $this->db->escapeLikeString($filter['penjab']);
            $filterSql .= " AND penjab.png_jawab LIKE '%$pj%' ";
        }
        // Poli di operasi agak tricky karena bisa ranap/ralan. Kita skip filter poli di query operasi atau join manual jika perlu.
        
        $k = $this->db->escapeLikeString($keyword);

        $sql = "SELECT operasi.no_rawat, reg_periksa.no_rkm_medis, pasien.nm_pasien,
                operasi.kode_paket, paket_operasi.nm_perawatan, operasi.tgl_operasi,
                penjab.png_jawab, 
                IF(operasi.status='Ralan', (select nm_poli from poliklinik where poliklinik.kd_poli=reg_periksa.kd_poli),
                  (select bangsal.nm_bangsal from kamar_inap inner join kamar inner join bangsal on kamar_inap.kd_kamar=kamar.kd_kamar 
                   and kamar.kd_bangsal=bangsal.kd_bangsal where kamar_inap.no_rawat=operasi.no_rawat limit 1 )) as ruangan,
                operator1.nm_dokter as operator1, 
                (IFNULL(operasi.biayaoperator1,0) + IFNULL(operasi.biayaoperator2,0) + IFNULL(operasi.biayaoperator3,0) +
                 IFNULL(operasi.biayaasisten_operator1,0) + IFNULL(operasi.biayaasisten_operator2,0) + IFNULL(operasi.biayaasisten_operator3,0) +
                 IFNULL(operasi.biayainstrumen,0) + IFNULL(operasi.biayadokter_anak,0) + IFNULL(operasi.biayaperawaat_resusitas,0) +
                 IFNULL(operasi.biayadokter_anestesi,0) + IFNULL(operasi.biayaasisten_anestesi,0) + IFNULL(operasi.biayaasisten_anestesi2,0) +
                 IFNULL(operasi.biayabidan,0) + IFNULL(operasi.biayabidan2,0) + IFNULL(operasi.biayabidan3,0) +
                 IFNULL(operasi.biayaperawat_luar,0) + IFNULL(operasi.biaya_omloop,0) + IFNULL(operasi.biaya_omloop2,0) +
                 IFNULL(operasi.biaya_omloop3,0) + IFNULL(operasi.biaya_omloop4,0) + IFNULL(operasi.biaya_omloop5,0) +
                 IFNULL(operasi.biaya_dokter_pjanak,0) + IFNULL(operasi.biaya_dokter_umum,0) + IFNULL(operasi.biayaalat,0) +
                 IFNULL(operasi.biayasewaok,0) + IFNULL(operasi.akomodasi,0) + IFNULL(operasi.bagian_rs,0) + IFNULL(operasi.biayasarpras,0)
                ) as total_biaya
                FROM operasi
                INNER JOIN reg_periksa ON operasi.no_rawat=reg_periksa.no_rawat
                INNER JOIN pasien ON reg_periksa.no_rkm_medis=pasien.no_rkm_medis
                INNER JOIN paket_operasi ON operasi.kode_paket=paket_operasi.kode_paket
                INNER JOIN penjab ON reg_periksa.kd_pj=penjab.kd_pj
                INNER JOIN dokter as operator1 ON operator1.kd_dokter=operasi.operator1
                $piutangJoin
                WHERE operasi.tgl_operasi BETWEEN '$tgl1' AND '$tgl2'
                $statusSql
                $filterSql
                AND (
                    operasi.no_rawat LIKE '%$k%' OR 
                    pasien.nm_pasien LIKE '%$k%' OR
                    paket_operasi.nm_perawatan LIKE '%$k%' OR
                    operator1.nm_dokter LIKE '%$k%'
                )
                ORDER BY operasi.tgl_operasi DESC";

        return $this->db->query($sql)->getResultArray();
    }

    // 3. RANAP DOKTER & PARAMEDIS
    public function getRanapDokterParamedis($tgl1, $tgl2, $status, $keyword, $filter)
    {
        $statusSql = $this->getStatusQuery($status);
        $piutangJoin = $this->getPiutangJoin($status);
        // Ranap pakai poliklinik di query, tapi biasanya ranap pakai bangsal. Namun di query join ada poliklinik.
        $filterSql = $this->getAdditionalFilter($filter, 'dokter.nm_dokter', 'poliklinik.nm_poli', 'penjab.png_jawab');
        $k = $this->db->escapeLikeString($keyword);

        $sql = "SELECT rawat_inap_drpr.no_rawat, reg_periksa.no_rkm_medis, pasien.nm_pasien,
                rawat_inap_drpr.kd_jenis_prw, jns_perawatan_inap.nm_perawatan,
                rawat_inap_drpr.kd_dokter, dokter.nm_dokter, rawat_inap_drpr.nip, petugas.nama,
                rawat_inap_drpr.tgl_perawatan, rawat_inap_drpr.jam_rawat, penjab.png_jawab,
                ifnull((select bangsal.nm_bangsal from kamar_inap 
                 inner join kamar inner join bangsal on kamar_inap.kd_kamar=kamar.kd_kamar 
                 and kamar.kd_bangsal=bangsal.kd_bangsal where kamar_inap.no_rawat=rawat_inap_drpr.no_rawat limit 1 ),'Ruang Terhapus' ) as ruang,
                rawat_inap_drpr.material, rawat_inap_drpr.bhp, rawat_inap_drpr.tarif_tindakandr, 
                rawat_inap_drpr.tarif_tindakanpr, rawat_inap_drpr.kso, rawat_inap_drpr.menejemen, rawat_inap_drpr.biaya_rawat
                FROM rawat_inap_drpr
                INNER JOIN reg_periksa ON rawat_inap_drpr.no_rawat=reg_periksa.no_rawat
                INNER JOIN pasien ON reg_periksa.no_rkm_medis=pasien.no_rkm_medis
                INNER JOIN jns_perawatan_inap ON rawat_inap_drpr.kd_jenis_prw=jns_perawatan_inap.kd_jenis_prw
                INNER JOIN dokter ON rawat_inap_drpr.kd_dokter=dokter.kd_dokter
                INNER JOIN petugas ON rawat_inap_drpr.nip=petugas.nip
                INNER JOIN poliklinik ON reg_periksa.kd_poli=poliklinik.kd_poli
                INNER JOIN penjab ON reg_periksa.kd_pj=penjab.kd_pj
                $piutangJoin
                WHERE CONCAT(rawat_inap_drpr.tgl_perawatan,' ',rawat_inap_drpr.jam_rawat) BETWEEN '$tgl1' AND '$tgl2'
                $statusSql
                $filterSql
                AND (
                    rawat_inap_drpr.no_rawat LIKE '%$k%' OR
                    pasien.nm_pasien LIKE '%$k%' OR
                    dokter.nm_dokter LIKE '%$k%' OR
                    petugas.nama LIKE '%$k%' OR
                    jns_perawatan_inap.nm_perawatan LIKE '%$k%'
                )
                ORDER BY rawat_inap_drpr.tgl_perawatan DESC, rawat_inap_drpr.jam_rawat DESC";
        
        return $this->db->query($sql)->getResultArray();
    }

    // 4. RADIOLOGI
    public function getRadiologi($tgl1, $tgl2, $status, $keyword, $filter)
    {
        $statusSql = $this->getStatusQuery($status);
        $piutangJoin = $this->getPiutangJoin($status);
        // Radiologi tidak join poliklinik di query utama, tapi subquery. Skip filter poli, atau join manual.
        // Filter dokter pakai dokter.nm_dokter (dokter radiologi/pj)
        $filterSql = "";
        if (!empty($filter['dokter'])) {
            $d = $this->db->escapeLikeString($filter['dokter']);
            $filterSql .= " AND dokter.nm_dokter LIKE '%$d%' ";
        }
        if (!empty($filter['penjab'])) {
            $pj = $this->db->escapeLikeString($filter['penjab']);
            $filterSql .= " AND penjab.png_jawab LIKE '%$pj%' ";
        }
        
        $k = $this->db->escapeLikeString($keyword);

        $sql = "SELECT periksa_radiologi.no_rawat, reg_periksa.no_rkm_medis, pasien.nm_pasien,
                periksa_radiologi.kd_jenis_prw, jns_perawatan_radiologi.nm_perawatan,
                periksa_radiologi.kd_dokter, dokter.nm_dokter, periksa_radiologi.nip, petugas.nama,
                periksa_radiologi.dokter_perujuk, perujuk.nm_dokter as perujuk,
                periksa_radiologi.tgl_periksa, periksa_radiologi.jam, penjab.png_jawab,
                periksa_radiologi.bagian_rs, periksa_radiologi.bhp, periksa_radiologi.tarif_perujuk,
                periksa_radiologi.tarif_tindakan_dokter, periksa_radiologi.tarif_tindakan_petugas,
                periksa_radiologi.kso, periksa_radiologi.menejemen, periksa_radiologi.biaya,
                IF(periksa_radiologi.status='Ralan',(select nm_poli from poliklinik where poliklinik.kd_poli=reg_periksa.kd_poli),
                (select bangsal.nm_bangsal from kamar_inap inner join kamar inner join bangsal on kamar_inap.kd_kamar=kamar.kd_kamar 
                and kamar.kd_bangsal=bangsal.kd_bangsal where kamar_inap.no_rawat=periksa_radiologi.no_rawat limit 1 )) as ruangan
                FROM periksa_radiologi 
                INNER JOIN reg_periksa ON periksa_radiologi.no_rawat=reg_periksa.no_rawat
                INNER JOIN pasien ON reg_periksa.no_rkm_medis=pasien.no_rkm_medis
                INNER JOIN dokter ON periksa_radiologi.kd_dokter=dokter.kd_dokter
                INNER JOIN dokter as perujuk ON periksa_radiologi.dokter_perujuk=perujuk.kd_dokter
                INNER JOIN petugas ON periksa_radiologi.nip=petugas.nip
                INNER JOIN penjab ON reg_periksa.kd_pj=penjab.kd_pj
                INNER JOIN jns_perawatan_radiologi ON periksa_radiologi.kd_jenis_prw=jns_perawatan_radiologi.kd_jenis_prw
                $piutangJoin
                WHERE CONCAT(periksa_radiologi.tgl_periksa,' ',periksa_radiologi.jam) BETWEEN '$tgl1' AND '$tgl2'
                $statusSql
                $filterSql
                AND (
                    perujuk.nm_dokter LIKE '%$k%' OR
                    petugas.nama LIKE '%$k%' OR
                    jns_perawatan_radiologi.nm_perawatan LIKE '%$k%' OR
                    dokter.nm_dokter LIKE '%$k%' OR 
                    periksa_radiologi.no_rawat LIKE '%$k%'
                )
                ORDER BY periksa_radiologi.tgl_periksa DESC, periksa_radiologi.jam DESC";

        return $this->db->query($sql)->getResultArray();
    }

    // 5. LABORAT
    public function getLaborat($tgl1, $tgl2, $status, $keyword, $filter)
    {
        $statusSql = $this->getStatusQuery($status);
        $piutangJoin = $this->getPiutangJoin($status);
        
        $filterSql = "";
        if (!empty($filter['dokter'])) {
            $d = $this->db->escapeLikeString($filter['dokter']);
            $filterSql .= " AND dokter.nm_dokter LIKE '%$d%' ";
        }
        if (!empty($filter['penjab'])) {
            $pj = $this->db->escapeLikeString($filter['penjab']);
            $filterSql .= " AND penjab.png_jawab LIKE '%$pj%' ";
        }

        $k = $this->db->escapeLikeString($keyword);

        $sql = "SELECT periksa_lab.no_rawat, reg_periksa.no_rkm_medis, pasien.nm_pasien,
                periksa_lab.kd_jenis_prw, jns_perawatan_lab.nm_perawatan,
                periksa_lab.kd_dokter, dokter.nm_dokter, periksa_lab.nip, petugas.nama,
                periksa_lab.dokter_perujuk, perujuk.nm_dokter as perujuk,
                periksa_lab.tgl_periksa, periksa_lab.jam, penjab.png_jawab,
                periksa_lab.bagian_rs, periksa_lab.bhp, periksa_lab.tarif_perujuk,
                periksa_lab.tarif_tindakan_dokter, periksa_lab.tarif_tindakan_petugas,
                periksa_lab.kso, periksa_lab.menejemen, periksa_lab.biaya,
                IF(periksa_lab.status='Ralan',(select nm_poli from poliklinik where poliklinik.kd_poli=reg_periksa.kd_poli),
                (select bangsal.nm_bangsal from kamar_inap inner join kamar inner join bangsal on kamar_inap.kd_kamar=kamar.kd_kamar 
                and kamar.kd_bangsal=bangsal.kd_bangsal where kamar_inap.no_rawat=periksa_lab.no_rawat limit 1 )) as ruangan
                FROM periksa_lab 
                INNER JOIN reg_periksa ON periksa_lab.no_rawat=reg_periksa.no_rawat
                INNER JOIN pasien ON reg_periksa.no_rkm_medis=pasien.no_rkm_medis
                INNER JOIN dokter ON periksa_lab.kd_dokter=dokter.kd_dokter
                INNER JOIN dokter as perujuk ON periksa_lab.dokter_perujuk=perujuk.kd_dokter
                INNER JOIN petugas ON periksa_lab.nip=petugas.nip
                INNER JOIN penjab ON reg_periksa.kd_pj=penjab.kd_pj
                INNER JOIN jns_perawatan_lab ON periksa_lab.kd_jenis_prw=jns_perawatan_lab.kd_jenis_prw
                $piutangJoin
                WHERE CONCAT(periksa_lab.tgl_periksa,' ',periksa_lab.jam) BETWEEN '$tgl1' AND '$tgl2'
                $statusSql
                $filterSql
                AND (
                    perujuk.nm_dokter LIKE '%$k%' OR
                    petugas.nama LIKE '%$k%' OR
                    periksa_lab.no_rawat LIKE '%$k%' OR
                    pasien.nm_pasien LIKE '%$k%'
                )
                ORDER BY periksa_lab.tgl_periksa DESC, periksa_lab.jam DESC";

        return $this->db->query($sql)->getResultArray();
    }

    // 6. DETAIL LABORAT
    public function getDetailLaborat($tgl1, $tgl2, $status, $keyword, $filter)
    {
        $statusSql = $this->getStatusQuery($status);
        $piutangJoin = $this->getPiutangJoin($status);
        
        $filterSql = "";
        if (!empty($filter['dokter'])) {
            $d = $this->db->escapeLikeString($filter['dokter']);
            $filterSql .= " AND dokter.nm_dokter LIKE '%$d%' ";
        }
        if (!empty($filter['penjab'])) {
            $pj = $this->db->escapeLikeString($filter['penjab']);
            $filterSql .= " AND penjab.png_jawab LIKE '%$pj%' ";
        }

        $k = $this->db->escapeLikeString($keyword);

        $sql = "SELECT detail_periksa_lab.no_rawat, reg_periksa.no_rkm_medis,
                pasien.nm_pasien, detail_periksa_lab.id_template, template_laboratorium.Pemeriksaan,
                periksa_lab.kd_dokter, dokter.nm_dokter, periksa_lab.nip,
                petugas.nama, periksa_lab.dokter_perujuk, penjab.png_jawab, perujuk.nm_dokter as perujuk,
                detail_periksa_lab.tgl_periksa, detail_periksa_lab.jam,
                IF(periksa_lab.status='Ralan',(select nm_poli from poliklinik where poliklinik.kd_poli=reg_periksa.kd_poli),
                (select bangsal.nm_bangsal from kamar_inap inner join kamar inner join bangsal on kamar_inap.kd_kamar=kamar.kd_kamar 
                and kamar.kd_bangsal=bangsal.kd_bangsal where kamar_inap.no_rawat=periksa_lab.no_rawat limit 1 )) as ruangan,
                detail_periksa_lab.bagian_rs, detail_periksa_lab.bhp, detail_periksa_lab.bagian_perujuk,
                detail_periksa_lab.bagian_dokter, detail_periksa_lab.bagian_laborat,
                detail_periksa_lab.kso, detail_periksa_lab.menejemen,
                detail_periksa_lab.biaya_item 
                FROM detail_periksa_lab 
                INNER JOIN reg_periksa ON detail_periksa_lab.no_rawat=reg_periksa.no_rawat 
                INNER JOIN pasien ON reg_periksa.no_rkm_medis=pasien.no_rkm_medis 
                INNER JOIN template_laboratorium ON detail_periksa_lab.id_template=template_laboratorium.id_template 
                INNER JOIN jns_perawatan_lab ON jns_perawatan_lab.kd_jenis_prw=detail_periksa_lab.kd_jenis_prw 
                INNER JOIN periksa_lab ON periksa_lab.no_rawat=detail_periksa_lab.no_rawat 
                    AND periksa_lab.kd_jenis_prw=detail_periksa_lab.kd_jenis_prw 
                    AND periksa_lab.tgl_periksa=detail_periksa_lab.tgl_periksa 
                    AND periksa_lab.jam=detail_periksa_lab.jam 
                INNER JOIN dokter ON periksa_lab.kd_dokter=dokter.kd_dokter 
                INNER JOIN petugas ON periksa_lab.nip=petugas.nip 
                INNER JOIN penjab ON reg_periksa.kd_pj=penjab.kd_pj 
                INNER JOIN dokter as perujuk ON perujuk.kd_dokter=periksa_lab.dokter_perujuk 
                $piutangJoin
                WHERE CONCAT(detail_periksa_lab.tgl_periksa,' ',detail_periksa_lab.jam) BETWEEN '$tgl1' AND '$tgl2'
                $statusSql
                $filterSql
                AND (
                    perujuk.nm_dokter LIKE '%$k%' OR
                    petugas.nama LIKE '%$k%' OR
                    detail_periksa_lab.no_rawat LIKE '%$k%' OR
                    pasien.nm_pasien LIKE '%$k%' OR
                    template_laboratorium.Pemeriksaan LIKE '%$k%'
                )
                ORDER BY detail_periksa_lab.tgl_periksa DESC, detail_periksa_lab.jam DESC";

        return $this->db->query($sql)->getResultArray();
    }
}