<?php if (!empty($antrian) && is_array($antrian)) : ?>
    <table class="data-table">
        <thead>
            <tr>
                <th width="15%">No. RM</th>
                <th width="30%">Pasien</th>
                <th width="25%">Dokter</th>
                <th width="15%">Klinik</th>
                <th width="15%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($antrian as $row) : ?>
                <?php 
                    // === 1. LOGIKA SENSOR NO. RM (Tetap) ===
                    $rm_asli = $row['no_rkm_medis'];
                    $rm_sensor = substr($rm_asli, 0, 4) . '**';

                    // === 2. LOGIKA SENSOR NAMA PASIEN (VOKAL DI-MASKING) ===
                    // Request: Masking huruf A I U E O
                    $nama_asli = trim($row['nm_pasien']);
                    
                    // str_ireplace = Case Insensitive (Huruf besar/kecil dianggap sama)
                    // Mengganti A, I, U, E, O dengan *
                    $nama_display = str_ireplace(['a', 'i', 'u', 'e', 'o'], '*', $nama_asli);
                    
                    // === 3. LOGIKA SINGKAT NAMA DOKTER (Tetap) ===
                    $nm_dokter = $row['nm_dokter'];
                    if(strlen($nm_dokter) > 20) {
                        $nm_dokter = substr($nm_dokter, 0, 20) . '..';
                    }
                ?>

                <tr>
                    <!-- No RM -->
                    <td style="font-family: monospace; font-weight: bold; font-size: 1.1rem;">
                        <?= esc($rm_sensor) ?>
                    </td>
                    
                    <!-- Nama Pasien (Vokal disensor) -->
                    <td style="text-transform: uppercase; font-weight:600;">
                        <?= esc($nama_display) ?>
                    </td>
                    
                    <!-- Nama Dokter -->
                    <td style="font-size: 0.95rem; color: #1565c0;">
                        <?= esc($nm_dokter) ?>
                    </td>

                    <!-- Klinik -->
                    <td style="font-size: 0.95rem;">
                        <?= esc($row['nm_poli']) ?>
                    </td>
                    
                    <!-- Status -->
                    <td>
                        <?php if ($row['jam_validasi'] == '00:00:00' || $row['jam_validasi'] == null) : ?>
                            <span class="new badge orange darken-2" data-badge-caption="Proses" style="float:none; border-radius:4px; font-weight:bold;"></span>
                        <?php else : ?>
                            <div style="color: #2e7d32; font-weight:bold; font-size: 0.9rem; display:flex; align-items:center;">
                                <i class="material-icons" style="font-size:1rem; margin-right:3px;">verified</i>
                                Tervalidasi
                            </div>
                            <small style="color:#555;"><?= esc(substr($row['jam_validasi'], 0, 5)) ?></small>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else : ?>
    <div class="msg-empty">
        <i class="material-icons" style="font-size: 3.5rem; color: #757575; opacity: 0.7;">assignment_turned_in</i><br>
        <span style="color: #424242; font-weight: 500;">Tidak ada antrian</span>
    </div>
<?php endif; ?>