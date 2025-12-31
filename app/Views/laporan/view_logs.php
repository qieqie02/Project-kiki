<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>

<div class="row">
    <div class="col-md-12">
        <div class="card shadow mb-4">
            <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-history me-2"></i> History Sinkronisasi Otomatis (Cron Job)</h5>
                <a href="<?= base_url('laporan/antrean_harian') ?>" class="btn btn-sm btn-light">
                    <i class="fas fa-arrow-left me-1"></i> Kembali ke Monitoring
                </a>
            </div>
            <div class="card-body">
                
                <!-- Filter Tanggal -->
                <form action="" method="get" class="row g-2 mb-4 align-items-end">
                    <div class="col-md-3">
                        <label class="small fw-bold mb-1">Filter Tanggal Poli</label>
                        <input type="date" name="tanggal" class="form-control" value="<?= $filter['tanggal'] ?>">
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100">
                            <i class="fas fa-search me-1"></i> Cari Log
                        </button>
                    </div>
                    <div class="col-md-7 text-end">
                        <div class="alert alert-warning py-1 px-3 d-inline-block mb-0 small">
                            <i class="fas fa-robot me-1"></i> 
                            Sistem otomatis berjalan setiap jam untuk menyisir antrean yang belum selesai.
                        </div>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-bordered table-striped table-hover small">
                        <thead class="table-secondary text-center">
                            <tr>
                                <th width="5%">No</th>
                                <th width="15%">Waktu Eksekusi</th>
                                <th width="15%">Kode Booking</th>
                                <th width="12%">Status Awal</th>
                                <th width="10%">Hasil</th>
                                <th>Keterangan / Pesan Error</th>
                                <th width="10%">Detail</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($logs)): ?>
                                <tr>
                                    <td colspan="7" class="text-center py-4 text-muted">Tidak ada history untuk tanggal ini.</td>
                                </tr>
                            <?php else: ?>
                                <?php $no = 1; foreach ($logs as $log): ?>
                                    <tr>
                                        <td class="text-center"><?= $no++ ?></td>
                                        <td class="text-center"><?= date('d/m/Y H:i:s', strtotime($log['created_at'])) ?></td>
                                        <td class="fw-bold text-primary"><?= $log['kodebooking'] ?></td>
                                        <td class="text-center">
                                            <span class="badge bg-secondary"><?= $log['status_awal'] ?></span>
                                        </td>
                                        <td class="text-center">
                                            <?php if ($log['hasil_sync'] == 'success'): ?>
                                                <span class="badge bg-success"><i class="fas fa-check-circle me-1"></i> Success</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger"><i class="fas fa-times-circle me-1"></i> Error</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <?= $log['pesan_error'] ?: '<span class="text-muted">Sinkronisasi berhasil tanpa kendala.</span>' ?>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-xs btn-info py-0 px-2 fw-bold text-white" 
                                                    onclick='showDebug(<?= json_encode($log['kodebooking']) ?>, <?= $log['debug_info'] ?>)'>
                                                <i class="fas fa-bug small"></i> Log
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Debug -->
<div class="modal fade" id="modalDebug" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title"><i class="fas fa-terminal me-2"></i> Sequence Debug Info</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body bg-dark">
                <div id="debugContent" class="text-success font-monospace small p-2" style="max-height: 400px; overflow-y: auto;">
                    <!-- Isi Log Muncul Disini -->
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function showDebug(kode, data) {
        let html = `<div class="mb-2 text-warning border-bottom border-secondary pb-1">Booking: ${kode}</div>`;
        if (Array.isArray(data)) {
            data.forEach(line => {
                html += `<div class="mb-1">> ${line}</div>`;
            });
        } else {
            html += `<div class="text-muted">Tidak ada informasi debug tambahan.</div>`;
        }
        
        $('#debugContent').html(html);
        new bootstrap.Modal(document.getElementById('modalDebug')).show();
    }
</script>

<style>
    .btn-xs { padding: 1px 5px; font-size: 10px; border-radius: 3px; }
    .font-monospace { font-family: 'Courier New', Courier, monospace; }
</style>

<?= $this->endSection() ?>