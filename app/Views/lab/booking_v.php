<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<style>
    /* STYLE FORMULIR KERTAS */
    .lab-form-container {
        background-color: white;
        border: 2px solid #333;
        padding: 30px;
        font-family: Arial, sans-serif;
        font-size: 12px;
        color: #000;
        line-height: 1.4;
    }
    .lab-header {
        border-bottom: 2px double #333;
        margin-bottom: 15px;
        padding-bottom: 10px;
    }
    .category-title {
        font-weight: bold;
        text-decoration: underline;
        text-transform: uppercase;
        margin-top: 12px;
        margin-bottom: 5px;
        display: block;
    }
    .subcategory-title {
        font-weight: bold;
        text-transform: uppercase;
        font-size: 11px;
        margin-top: 8px;
        display: block;
    }
    .form-check-label {
        font-size: 11px;
        cursor: pointer;
        line-height: 1.2;
    }
    .form-check-input {
        border: 1px solid #000;
        border-radius: 0;
        width: 14px;
        height: 14px;
        margin-top: 2px;
    }
    .dotted-line {
        border-bottom: 1px dotted #000;
        display: inline-block;
        min-width: 150px;
        font-weight: bold;
        color: #000;
        padding: 0 5px;
    }
    .column-border {
        border-right: 1px solid #ddd;
        padding-right: 15px;
    }
    .form-check {
        margin-bottom: 1px;
        padding-left: 20px;
    }
    
    /* STYLE SEARCH DROPDOWN */
    #hasil_pasien {
        display: none;
        z-index: 10000;
        width: 100%;
        max-height: 350px;
        overflow-y: auto;
        box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    }
    .item-pasien b {
        color: #0d6efd;
        text-decoration: underline;
    }
    
    .btn-save-floating {
        position: fixed;
        bottom: 30px;
        right: 30px;
        z-index: 1000;
        padding: 15px 30px;
        font-weight: bold;
        border-radius: 50px;
        box-shadow: 0 5px 15px rgba(0,0,0,0.3);
    }

    @media print {
        .no-print { display: none; }
        .lab-form-container { border: none; }
    }
</style>

<div class="container my-4">
    <!-- TOOLBAR PENCARIAN -->
    <div class="card mb-4 no-print bg-light border-primary shadow-sm">
        <div class="card-body">
            <div class="row align-items-center">
                <div class="col-md-5 position-relative">
                    <label class="fw-bold mb-1"><i class="fas fa-user-search me-1"></i> Cari Pasien (No.RM / Nama)</label>
                    <div class="input-group">
                        <input type="text" id="search_pasien" class="form-control" placeholder="Ketik No.RM atau Nama Pasien..." autocomplete="off">
                        <span class="input-group-text bg-white"><i class="fas fa-search text-muted"></i></span>
                    </div>
                    <!-- Wadah Hasil Dropdown -->
                    <div id="hasil_pasien" class="list-group position-absolute shadow-lg"></div>
                </div>
                <div class="col-md-7 text-end">
                    <h3 class="text-primary mb-0 fw-bold">FORMULIR PERMINTAAN LAB</h3>
                    <small class="text-muted">Laboratorium Klinik SIMRS Khanza</small>
                </div>
            </div>
        </div>
    </div>

    <form id="formBookingLab">
        <?= csrf_field() ?>
        <div class="lab-form-container shadow-sm mb-5">
            
            <!-- HEADER INFO PASIEN (KERTAS) -->
            <div class="lab-header">
                <div class="row">
                    <div class="col-md-6">
                        <table class="w-100">
                            <tr>
                                <td width="110">Nama Pasien</td>
                                <td>: <span id="lbl_nama" class="dotted-line" style="min-width: 250px;">-</span></td>
                            </tr>
                            <tr>
                                <td>Umur / JK</td>
                                <td>: <span id="lbl_umur" class="dotted-line" style="min-width: 50px;">0</span> Th / <span id="lbl_jk" class="dotted-line" style="min-width: 40px;">-</span></td>
                            </tr>
                            <tr>
                                <td>Alamat</td>
                                <td>: <span id="lbl_alamat" class="dotted-line" style="min-width: 250px;">-</span></td>
                            </tr>
                        </table>
                    </div>
                    <div class="col-md-6">
                        <table class="w-100">
                            <tr>
                                <td width="110">Dokter Pengirim</td>
                                <td>: 
                                    <select name="kd_dokter" class="form-select form-select-sm d-inline-block border-0 border-bottom rounded-0 p-0" style="width: 250px; height: 20px; font-weight: bold;">
                                        <option value="">-- Pilih Dokter --</option>
                                        <?php foreach($list_dokter as $dr): ?>
                                            <option value="<?= $dr->kd_dokter ?>"><?= $dr->nm_dokter ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </td>
                            </tr>
                            <tr>
                                <td>Diagnosis</td>
                                <td>: <input type="text" name="diagnosis" class="form-control form-control-sm d-inline-block border-0 border-bottom rounded-0 p-0" style="width: 250px; font-size: 12px;" placeholder="................................"></td>
                            </tr>
                            <tr>
                                <td>Tanggal</td>
                                <td>: <input type="date" name="tanggal" class="border-0 border-bottom" value="<?= date('Y-m-d') ?>" style="font-weight: bold;"></td>
                            </tr>
                        </table>
                    </div>
                </div>
                <input type="hidden" name="no_rm" id="selected_no_rm">
            </div>

            <!-- GRID PEMERIKSAAN 4 KOLOM -->
            <div class="row">
                
                <!-- KOLOM 1 -->
                <div class="col-md-3 column-border">
                    <span class="category-title">HEMATOLOGI</span>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000075-RJ" id="h1"><label class="form-check-label" for="h1">Rutin (Hb, Leu, Eri, Diff, LED)</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000096-RJ" id="h2"><label class="form-check-label" for="h2">Hemoglobin</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000107-RJ" id="h3"><label class="form-check-label" for="h3">Leukosit</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000097-RJ" id="h4"><label class="form-check-label" for="h4">Hitung Jenis</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000103-RJ" id="h5"><label class="form-check-label" for="h5">L E D</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000109-RJ" id="h6"><label class="form-check-label" for="h6">Malaria</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000084-RJ" id="h7"><label class="form-check-label" for="h7">Eritrosit</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000148-RJ" id="h8"><label class="form-check-label" for="h8">Trombosit</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000095-RJ" id="h9"><label class="form-check-label" for="h9">Hematokrit</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000127-RJ" id="h10"><label class="form-check-label" for="h10">Retikulosit</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000112-RJ" id="h11"><label class="form-check-label" for="h11">W. Perdarahan (BT)</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000111-RJ" id="h12"><label class="form-check-label" for="h12">W. Pembekuan (CT)</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000195-RJ" id="h13"><label class="form-check-label" for="h13">Coomb's Test</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000121-RJ" id="h14"><label class="form-check-label" for="h14">Rumple Leede</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000093-RJ" id="h15"><label class="form-check-label" for="h15">Golongan Darah / Rh</label></div>

                    <span class="category-title">TEST KEHAMILAN</span>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000144-RJ" id="tk1"><label class="form-check-label" for="tk1">Event Test (Latex)</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000145-RJ" id="tk2"><label class="form-check-label" for="tk2">Test Pack (Strip)</label></div>
                </div>

                <!-- KOLOM 2 -->
                <div class="col-md-3 column-border">
                    <span class="category-title">URINE</span>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000233-RJ" id="u1"><label class="form-check-label" for="u1">Lengkap</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000235-RJ" id="u2"><label class="form-check-label" for="u2">Protein</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000126-RJ" id="u3"><label class="form-check-label" for="u3">Glukosa (Reduksi)</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000054-RJ" id="u4"><label class="form-check-label" for="u4">Keton</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000057-RJ" id="u5"><label class="form-check-label" for="u5">Bilirubin</label></div>

                    <span class="category-title">KIMIA DARAH</span>
                    <span class="subcategory-title">FUNGSI HATI</span>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000045-RJ" id="kh1"><label class="form-check-label" for="kh1">Alk. Phosphatase</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000056-RJ" id="kh2"><label class="form-check-label" for="kh2">Bil Total/Dir/Indir</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000125-RJ" id="kh3"><label class="form-check-label" for="kh3">Protein Total/Alb/Glob</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000141-RJ" id="kh4"><label class="form-check-label" for="kh4">SGOT / ASAT</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000142-RJ" id="kh5"><label class="form-check-label" for="kh5">SGPT / ALAT</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000088-RJ" id="kh6"><label class="form-check-label" for="kh6">Gamma GT</label></div>

                    <span class="subcategory-title">FUNGSI JANTUNG</span>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000198-RJ" id="kj1"><label class="form-check-label" for="kj1">LDH</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000068-RJ" id="kj2"><label class="form-check-label" for="kj2">CK-MB</label></div>

                    <span class="subcategory-title">FUNGSI GINJAL</span>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000199-RJ" id="kg1"><label class="form-check-label" for="kg1">Ureum</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000072-RJ" id="kg2"><label class="form-check-label" for="kg2">Creatinine</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000052-RJ" id="kg3"><label class="form-check-label" for="kg3">Asam Urat</label></div>
                </div>

                <!-- KOLOM 3 -->
                <div class="col-md-3 column-border">
                    <span class="category-title">LEMAK</span>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000147-RJ" id="l1"><label class="form-check-label" for="l1">Triglyserida</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000066-RJ" id="l2"><label class="form-check-label" for="l2">Cholesterol Total</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000196-RJ" id="l3"><label class="form-check-label" for="l3">HDL / LDL Direct</label></div>

                    <span class="category-title">DIABETES</span>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000005049-RJ" id="d1"><label class="form-check-label" for="d1">Glukosa Puasa</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000005050-RJ" id="d2"><label class="form-check-label" for="d2">Glukosa 2 jam PP</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000091-RJ" id="d3"><label class="form-check-label" for="d3">Glukosa sewaktu</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000201-RJ" id="d4"><label class="form-check-label" for="d4">HbA1C</label></div>

                    <span class="category-title">DRUG ABUSED</span>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000047-RJ" id="da1"><label class="form-check-label" for="da1">Amphetamine</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000110-RJ" id="da2"><label class="form-check-label" for="da2">Marihuana (THC)</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000113-RJ" id="da3"><label class="form-check-label" for="da3">Morphine / Opiate</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000204-RJ" id="da4"><label class="form-check-label" for="da4"><b>PAKET 5 PARAMETER</b></label></div>

                    <span class="category-title">HEPATITIS</span>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000094-RJ" id="hep1"><label class="form-check-label" for="hep1">HBsAg (ICT)</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000049-RJ" id="hep2"><label class="form-check-label" for="hep2">Anti HBs</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000050-RJ" id="hep3"><label class="form-check-label" for="hep3">Anti HCV</label></div>
                </div>

                <!-- KOLOM 4 -->
                <div class="col-md-3">
                    <span class="category-title">AIDS Test</span>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000051-RJ" id="a1"><label class="form-check-label" for="a1">Anti HIV</label></div>

                    <span class="category-title">SEROLOGI</span>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000132-RJ" id="s1"><label class="form-check-label" for="s1">VDRL / RPR</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000205-RJ" id="s2"><label class="form-check-label" for="s2">TPHA</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000130-RJ" id="s3"><label class="form-check-label" for="s3">Rheumatoid Factor</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000053-RJ" id="s4"><label class="form-check-label" for="s4">ASTO</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000073-RJ" id="s5"><label class="form-check-label" for="s5">CRP</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000185-RJ" id="s6"><label class="form-check-label" for="s6">Widal</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000005408-RJ" id="s7"><label class="form-check-label" for="s7">Dengue NS1 / IgG IgM</label></div>

                    <span class="category-title">MIKROSKOPIS</span>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000138-RJ" id="m1"><label class="form-check-label" for="m1">Pewarnaan Gram</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000267-RJ" id="m2"><label class="form-check-label" for="m2">Sekret Urethra / Vagina</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000135-RJ" id="m3"><label class="form-check-label" for="m3">BTA Sediaan Langsung</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000139-RJ" id="m4"><label class="form-check-label" for="m4">Jamur (KOH)</label></div>

                    <span class="category-title">LAIN-LAIN</span>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000048-RJ" id="ll1"><label class="form-check-label" for="ll1">Analisa Sperma</label></div>
                    <div class="form-check"><input class="form-check-input" type="checkbox" name="lab[]" value="P000000133-RJ" id="ll2"><label class="form-check-label" for="ll2">Faeces Rutin</label></div>
                </div>
            </div>

            <!-- FOOTER DOTTED -->
            <div class="mt-4 border-top pt-2">
                <span class="fw-bold">TEST LAIN-LAIN:</span>
                <div class="dotted-line w-100 mt-1"></div>
                <div class="dotted-line w-100 mt-2"></div>
            </div>
        </div>

        <button type="button" id="btn_simpan_booking" class="btn btn-success btn-lg btn-save-floating">
            <i class="fas fa-save me-2"></i> SIMPAN BOOKING LAB
        </button>
    </form>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    
    // SETUP CSRF UNTUK SEMUA REQUEST AJAX POST
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="X-CSRF-TOKEN"]').attr('content')
        }
    });

    var delayTimer;

    // FUNGSI LIVE SEARCH
    $("#search_pasien").on("keyup", function() {
        var keyword = $(this).val();
        clearTimeout(delayTimer);

        if (keyword.length < 3) {
            $("#hasil_pasien").hide().html("");
            return;
        }

        delayTimer = setTimeout(function() {
            $.ajax({
                url: "<?= base_url('lab/get-pasien') ?>",
                type: "POST", // Request POST butuh CSRF Token
                data: { keyword: keyword },
                dataType: "json",
                success: function(data) {
                    // Jika sukses, tampilkan hasil (kode Anda sebelumnya)
                    var html = "";
                    if (data.length > 0) {
                        data.forEach(function(p) {
                            var regex = new RegExp('(' + keyword + ')', 'gi');
                            var namaH = p.nm_pasien.replace(regex, "<b>$1</b>");
                            var rmH = p.no_rkm_medis.replace(regex, "<b>$1</b>");
                            html += `<button type="button" class="list-group-item list-group-item-action item-pasien" data-rm="${p.no_rkm_medis}" data-nama="${p.nm_pasien}" data-jk="${p.jk}" data-lahir="${p.tgl_lahir}" data-alamat="${p.alamat}">
                                        <span>${rmH} - ${namaH}</span>
                                     </button>`;
                        });
                        $("#hasil_pasien").html(html).show();
                    }
                }
            });
        }, 500);
    });
});

    // 3. HANDLE KLIK PADA HASIL PENCARIAN
    $(document).on("click", ".item-pasien", function() {
        var p = $(this).data();
        
        // Update Tampilan Header (Dotted Lines)
        $("#selected_no_rm").val(p.rm);
        $("#lbl_nama").text(p.nama);
        $("#lbl_jk").text(p.jk == 'L' ? 'Laki-Laki' : 'Perempuan');
        $("#lbl_alamat").text(p.alamat);
        
        // Hitung Umur Sederhana
        if(p.lahir) {
            var birth = new Date(p.lahir);
            var now = new Date();
            var diff = now.getFullYear() - birth.getFullYear();
            $("#lbl_umur").text(diff);
        }

        // Selesaikan input
        $("#search_pasien").val(p.rm + " - " + p.nama);
        $("#hasil_pasien").hide().html("");
    });

    // Sembunyikan pencarian jika klik di luar area
    $(document).on("click", function(e) {
        if (!$(e.target).closest('.col-md-5').length) {
            $("#hasil_pasien").hide();
        }
    });

    // 4. SIMPAN BOOKING
    $("#btn_simpan_booking").click(function() {
        var no_rm = $("#selected_no_rm").val();
        var dokter = $("select[name='kd_dokter']").val();
        var checks = $(".form-check-input:checked").length;

        if(!no_rm) return alert("Silahkan cari dan pilih pasien terlebih dahulu!");
        if(!dokter) return alert("Silahkan pilih dokter pengirim!");
        if(checks == 0) return alert("Pilih minimal satu jenis pemeriksaan!");

        if(confirm("Simpan booking pemeriksaan lab ini?")) {
            $.ajax({
                url: "<?= base_url('lab/simpan-booking') ?>",
                type: "POST",
                data: $("#formBookingLab").serialize(),
                success: function(res) {
                    alert(res.msg);
                    if(res.status == 'success') {
                        window.location.reload();
                    }
                }
            });
        }
    });
});
</script>
<?= $this->endSection() ?>