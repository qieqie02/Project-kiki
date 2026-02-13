<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-3">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-users-cog me-2"></i>Manajemen User & Hak Akses</h5>
            <button class="btn btn-success btn-sm" onclick="modalUser()"><i class="fas fa-plus"></i> Tambah User</button>
        </div>
        <div class="card-body">
            
            <!-- Alert Notifikasi -->
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <?= session()->getFlashdata('success') ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle" id="tableUser">
                    <thead class="table-secondary">
                        <tr>
                            <th width="5%">No</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Role</th>
                            <th width="25%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $i => $u): ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td><?= esc($u['username']) ?></td>
                            <td><?= esc($u['nama']) ?></td>
                            <td>
                                <span class="badge bg-<?= ($u['role']=='admin')?'danger':'primary' ?>">
                                    <?= strtoupper($u['role']) ?>
                                </span>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <button class="btn btn-warning btn-sm" onclick='editUser(<?= json_encode($u) ?>)'>
                                        <i class="fas fa-edit"></i> Edit
                                    </button>
                                    <button class="btn btn-info btn-sm text-white" onclick="settingAkses(<?= $u['id'] ?>, '<?= esc($u['nama']) ?>')">
                                        <i class="fas fa-key"></i> Hak Akses
                                    </button>
                                    <form action="<?= base_url('setting/users/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                                        <?= csrf_field() ?>
                                        <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                        <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i> Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                        <?php if(empty($users)): ?>
                            <tr>
                                <td colspan="5" class="text-center italic">Data user belum ada.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL FORM USER (TAMBAH / EDIT) -->
<div class="modal fade" id="modalUser" tabindex="-1" aria-labelledby="modalUserLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="modalUserLabel">Form User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="<?= base_url('setting/users/save') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="id" id="id_user">
                    
                    <div class="mb-3">
                        <label class="form-label">Username</label>
                        <input type="text" name="username" id="username" class="form-control" required autocomplete="off">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-control" required>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Password</label>
                        <input type="password" name="password" id="password" class="form-control" placeholder="Kosongkan jika tidak ingin mengubah password">
                        <small class="text-muted" id="pass_note"></small>
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label">Role</label>
                        <select name="role" id="role" class="form-select">
                            <option value="user">User Biasa (Terbatas)</option>
                            <option value="admin">Administrator (Penuh)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL HAK AKSES -->
<div class="modal fade" id="modalAkses" tabindex="-1" aria-labelledby="modalAksesLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title" id="modalAksesLabel"><i class="fas fa-shield-alt me-2"></i>Setting Hak Akses: <span id="akses_nama_user" class="fw-bold"></span></h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
                <input type="hidden" id="akses_user_id">
                
                <div class="alert alert-light border small">
                    <i class="fas fa-info-circle me-1"></i> Centang menu yang ingin diberikan kepada user ini. Perubahan akan langsung aktif saat user login kembali.
                </div>

                <div class="row" id="container-akses">
                    <?php 
                    $currentCat = '';
                    foreach($menus as $m): 
                        // Heading Category
                        if($currentCat != $m['category']):
                            $currentCat = $m['category'];
                            echo '<div class="col-12 mt-3 mb-2"><h6 class="fw-bold border-bottom pb-1 text-primary"><i class="fas fa-folder-open me-2"></i>'.strtoupper($currentCat).'</h6></div>';
                        endif;
                    ?>
                    <div class="col-md-6 mb-2">
                        <div class="form-check form-switch">
                            <input class="form-check-input check-menu" type="checkbox" value="<?= $m['id'] ?>" id="menu_<?= $m['id'] ?>">
                            <label class="form-check-label" for="menu_<?= $m['id'] ?>">
                                <?= $m['menu_name'] ?>
                            </label>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div>
            <div class="modal-footer bg-light">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-primary" onclick="simpanAkses()">
                    <i class="fas fa-save me-1"></i> Simpan Hak Akses
                </button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Inisialisasi Modal Bootstrap 5
    const userModalObj = new bootstrap.Modal(document.getElementById('modalUser'));
    const aksesModalObj = new bootstrap.Modal(document.getElementById('modalAkses'));

    /**
     * Munculkan modal tambah user baru
     */
    function modalUser() {
        document.getElementById('modalUserLabel').innerText = 'Tambah User Baru';
        $('#id_user').val('');
        $('#username').val('');
        $('#nama').val('');
        $('#role').val('user');
        $('#password').attr('placeholder', 'Masukkan password');
        $('#password').attr('required', true);
        userModalObj.show();
    }

    /**
     * Munculkan modal edit user dengan data existing
     */
    function editUser(data) {
        document.getElementById('modalUserLabel').innerText = 'Edit User: ' + data.nama;
        $('#id_user').val(data.id);
        $('#username').val(data.username);
        $('#nama').val(data.nama);
        $('#role').val(data.role);
        $('#password').attr('placeholder', 'Isi jika ingin mengganti password');
        $('#password').attr('required', false);
        userModalObj.show();
    }

    /**
     * Mengambil data hak akses user dari server via AJAX
     */
    function settingAkses(userId, nama) {
        $('#akses_user_id').val(userId);
        $('#akses_nama_user').text(nama);
        
        // Reset semua checkbox menjadi uncheck
        $('.check-menu').prop('checked', false);

        // Load Akses via AJAX ke route: setting/users/get_access
        $.ajax({
            url: '<?= base_url("setting/users/get_access") ?>',
            method: 'POST',
            data: { 
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>',
                user_id: userId 
            },
            dataType: 'json',
            beforeSend: function() {
                // Bisa ditambahkan loading spinner jika perlu
            },
            success: function(response) {
                // Response diharapkan berupa array of menu_id: [1, 2, 5]
                if (response && response.length > 0) {
                    response.forEach(function(menuId) {
                        $('#menu_' + menuId).prop('checked', true);
                    });
                }
                aksesModalObj.show();
            },
            error: function(xhr) {
                alert('Gagal mengambil data hak akses.');
                console.log(xhr.responseText);
            }
        });
    }

    /**
     * Menyimpan perubahan hak akses ke server via AJAX
     */
    function simpanAkses() {
        let userId = $('#akses_user_id').val();
        let selectedMenus = [];
        
        // Ambil semua menu_id yang dicentang
        $('.check-menu:checked').each(function() {
            selectedMenus.push($(this).val());
        });

        $.ajax({
            url: '<?= base_url("setting/users/save_access") ?>',
            method: 'POST',
            data: {
                '<?= csrf_token() ?>': '<?= csrf_hash() ?>',
                user_id: userId,
                menu_ids: selectedMenus
            },
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    alert('Hak akses berhasil diperbarui!');
                    aksesModalObj.hide();
                } else {
                    alert('Gagal menyimpan: ' + (response.message || 'Terjadi kesalahan'));
                }
            },
            error: function(xhr) {
                alert('Terjadi kesalahan pada server.');
                console.log(xhr.responseText);
            }
        });
    }
</script>
<?= $this->endSection() ?>