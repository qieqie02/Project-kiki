<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="card shadow mb-4">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0"><i class="fas fa-mobile-alt me-2"></i> Monitoring Task ID Mobile JKN</h5>
    </div>
    <div class="card-body">
        
        <!-- Filter Form -->
        <form action="" method="GET" class="p-3 bg-light border rounded mb-4">
            <div class="row g-2">
                <div class="col-md-3">
                    <label class="fw-bold small">Dari Tanggal</label>
                    <input type="date" name="tgl_awal" class="form-control" value="<?= $filter['tgl_awal'] ?>">
                </div>
                <div class="col-md-3">
                    <label class="fw-bold small">Sampai Tanggal</label>
                    <input type="date" name="tgl_akhir" class="form-control" value="<?= $filter['tgl_akhir'] ?>">
                </div>
                <div class="col-md-4">
                    <input type="text" name="keyword" class="form-control mt-4" placeholder="Cari Kode Booking / Nama..." value="<?= $filter['keyword'] ?>">
                </div>
                <div class="col-md-2">
                    <button class="btn btn-success w-100 fw-bold mt-4" type="submit">Tampilkan</button>
                </div>
            </div>
        </form>

        <!-- TABEL -->
        <div class="table-responsive">
            <table class="table table-bordered table-striped align-middle small" id="tabelTask">
                <thead class="table-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>Kode Booking</th>
                        <th>Pasien</th>
                        <th>Poli - Dokter</th>
                        <th width="10%">Waktu RS</th>
                        <th width="10%">Waktu BPJS</th>
                        <th width="15%">Task Name</th>
                        <th width="5%">ID</th>
                        <th width="5%">Status</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; if(!empty($task_data)): foreach($task_data as $row): ?>
                    <tr class="row-data" data-booking="<?= $row['kodebooking'] ?>">
                        <td class="text-center"><?= $no++ ?></td>
                        <td class="fw-bold text-primary"><?= $row['kodebooking'] ?></td>
                        <td>
                            <?= $row['nm_pasien'] ?><br>
                            <small class="text-muted"><?= $row['no_rkm_medis'] ?></small>
                        </td>
                        <td>
                            <?= $row['nm_poli'] ?><br>
                            <small class="text-muted"><?= $row['nm_dokter'] ?></small>
                        </td>
                        
                        <!-- Kolom yang akan diisi AJAX -->
                        <td class="text-center col-wakturs"><i class="fas fa-minus text-muted"></i></td>
                        <td class="text-center col-waktu"><i class="fas fa-minus text-muted"></i></td>
                        <td class="col-taskname text-muted">Menunggu...</td>
                        <td class="text-center fw-bold col-taskid">-</td>
                        <td class="text-center col-status">
                            <div class="spinner-border spinner-border-sm text-secondary" role="status"></div>
                        </td>
                    </tr>
                    <?php endforeach; else: ?>
                    <tr><td colspan="9" class="text-center py-5">Data tidak ditemukan</td></tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- JAVASCRIPT AJAX -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script>
$(document).ready(function() {
    
    // Fungsi untuk memproses baris satu per satu
    function processRow(index) {
        var rows = $('.row-data');
        if (index >= rows.length) return; // Stop jika sudah habis

        var currentRow = $(rows[index]);
        var kodeBooking = currentRow.data('booking');
        
        // Update status jadi loading
        currentRow.find('.col-status').html('<div class="spinner-border spinner-border-sm text-primary"></div>');

        $.ajax({
            url: '<?= base_url("laporan/cek_bpjs") ?>',
            type: 'POST',
            data: { kodebooking: kodeBooking },
            dataType: 'json',
            success: function(response) {
                // Isi data ke kolom
                currentRow.find('.col-wakturs').text(response.wakturs);
                currentRow.find('.col-waktu').text(response.waktu);
                currentRow.find('.col-taskname').text(response.taskname);
                currentRow.find('.col-taskid').text(response.taskid);

                // Styling warna baris
                currentRow.find('.col-status').html('<i class="fas fa-check text-success"></i>');
                
                if(response.taskid == 3) currentRow.addClass('table-primary');
                if(response.taskid == 5) currentRow.addClass('table-success');
                if(response.taskid == 99) currentRow.addClass('table-danger');

                // Lanjut ke baris berikutnya (Recursive)
                processRow(index + 1);
            },
            error: function() {
                currentRow.find('.col-taskname').text('Gagal Koneksi');
                currentRow.find('.col-status').html('<i class="fas fa-times text-danger"></i>');
                // Tetap lanjut ke baris berikutnya walau error
                processRow(index + 1);
            }
        });
    }

    // Mulai proses dari baris pertama (index 0)
    processRow(0);
});
</script>

<?= $this->endSection() ?>