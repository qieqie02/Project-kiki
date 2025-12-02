<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="container-fluid mt-3">
    <div class="card shadow-sm">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"><i class="fas fa-users-cog me-2"></i>Manajemen User & Hak Akses</h5>
            <button class="btn btn-success btn-sm" onclick="modalUser()"><i class="fas fa-plus"></i> Tambah User</button>
        </div>
        <div class="card-body">
            
            <?php if(session()->getFlashdata('success')): ?>
                <div class="alert alert-success"><?= session()->getFlashdata('success') ?></div>
            <?php endif; ?>

            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead class="table-secondary">
                        <tr>
                            <th>No</th>
                            <th>Username</th>
                            <th>Nama Lengkap</th>
                            <th>Role</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($users as $i => $u): ?>
                        <tr>
                            <td><?= $i+1 ?></td>
                            <td><?= $u['username'] ?></td>
                            <td><?= $u['nama'] ?></td>
                            <td><span class="badge bg-<?= ($u['role']=='admin')?'danger':'primary' ?>"><?= $u['role'] ?></span></td>
                            <td>
                                <button class="btn btn-warning btn-sm" onclick='editUser(<?= json_encode($u) ?>)'>
                                    <i class="fas fa-edit"></i> Edit
                                </button>
                                <button class="btn btn-info btn-sm text-white" onclick="settingAkses(<?= $u['id'] ?>, '<?= $u['nama'] ?>')">
                                    <i class="fas fa-key"></i> Hak Akses
                                </button>
                                <form action="<?= base_url('setting/users/delete') ?>" method="post" class="d-inline" onsubmit="return confirm('Hapus user ini?')">
                                    <?= csrf_field() ?>
                                    <input type="hidden" name="id" value="<?= $u['id'] ?>">
                                    <button class="btn btn-danger btn-sm"><i class="fas fa-trash"></i></button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- MODAL FORM USER -->
<div class="modal fade" id="modalUser" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Form User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="<?= base_url('setting/users/save') ?>" method="post">
                <?= csrf_field() ?>
                <div class="modal-body">
                    <input type="hidden" name="id" id="id">
                    <div class="mb-3">
                        <label>Username</label>
                        <input type="text" name="username" id="username" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Nama Lengkap</label>
                        <input type="text" name="nama" id="nama" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control" placeholder="Isi jika ingin mengganti password">
                    </div>
                    <div class="mb-3">
                        <label>Role</label>
                        <select name="role" id="role" class="form-select">
                            <option value="user">User Biasa</option>
                            <option value="admin">Administrator</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL HAK AKSES -->
<div class="modal fade" id="modalAkses" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Setting Hak Akses: <span id="akses_nama_user" class="fw-bold"></span></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" id="akses_user_id">
                
                <div class="row">
                    <?php 
                    $currentCat = '';
                    foreach($menus as $m): 
                        if($currentCat != $m['category']):
                            $currentCat = $m['category'];
                            echo '<div class="col-12 mt-3"><h6 class="fw-bold border-bottom pb-1 text-primary">'.$currentCat.'</h6></div>';
                        endif;
                    ?>
                    <div class="col-md-6">
                        <div class="form-check">
                            <input class="form-check-input check-menu" type="checkbox" value="<?= $m['id'] ?>" id="menu_<?= $m['id'] ?>">
                            <label class="form-check-label" for="menu_<?= $m['id'] ?>">
                                <?= $m['menu_name'] ?>
                            </label>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>

            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-primary" onclick="simpanAkses()">Simpan Perubahan</button>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
    // Modal Tambah/Edit User
    var userModal = new bootstrap.Modal(document.getElementById('modalUser'));
    var aksesModal = new bootstrap.Modal(document.getElementById('modalAkses'));

    function modalUser() {
        $('#id').val('');
        $('#username').val('');
        $('#nama').val('');
        $('#role').val('user');
        userModal.show();
    }

    function editUser(data) {
        $('#id').val(data.id);
        $('#username').val(data.username);
        $('#nama').val(data.nama);
        $('#role').val(data.role);
        userModal.show();
    }

    // Modal Hak Akses
    function settingAkses(userId, nama) {
        $('#akses_user_id').val(userId);
        $('#akses_nama_user').text(nama);
        
        // Reset Checkbox
        $('.check-menu').prop('checked', false);

        // Load Akses via AJAX
        $.ajax({
            url: '<?= base_url("setting/users/get_access") ?>',
            method: 'POST',
            data: { 
                <?= csrf_token() ?>: '<?= csrf_hash() ?>',
                user_id: userId 
            },
            success: function(response) {
                // Centang checkbox sesuai data
                response.forEach(function(menuId) {
                    $('#menu_' + menuId).prop('checked', true);
                });
                aksesModal.show();
            }
        });
    }

    function simpanAkses() {
        let userId = $('#akses_user_id').val();
        let selectedMenus = [];
        
        $('.check-menu:checked').each(function() {
            selectedMenus.push($(this).val());
        });

        $.ajax({
            url: '<?= base_url("setting/users/save_access") ?>',
            method: 'POST',
            data: {
                <?= csrf_token() ?>: '<?= csrf_hash() ?>',
                user_id: userId,
                menu_ids: selectedMenus
            },
            success: function(response) {
                alert('Hak akses berhasil disimpan!');
                aksesModal.hide();
            }
        });
    }
</script>
<?= $this->endSection() ?>