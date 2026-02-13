<?php if (!empty($antrian) && is_array($antrian)) : ?>
    <table class="modern-table">
        <thead>
            <tr>
                <th width="15%">No. RM</th>
                <th width="35%">Pasien</th>
                <th width="30%">Dokter/Klinik</th>
                <th width="20%">Status</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($antrian as $row) : ?>
                <?php 
                    // === 1. LOGIKA SENSOR NO. RM ===
                    $rm_asli = $row['no_rkm_medis'];
                    $rm_sensor = substr($rm_asli, 0, 4) . '**';

                    // === 2. LOGIKA SENSOR NAMA PASIEN (VOKAL DI-MASKING) ===
                    $nama_asli = trim($row['nm_pasien']);
                    $nama_display = str_ireplace(['a', 'i', 'u', 'e', 'o'], '*', $nama_asli);
                    
                    // === 3. LOGIKA SINGKAT NAMA DOKTER ===
                    $nm_dokter = $row['nm_dokter'];
                    if(strlen($nm_dokter) > 25) {
                        $nm_dokter = substr($nm_dokter, 0, 25) . '..';
                    }
                ?>

                <tr>
                    <!-- No RM dengan style Orbitron/Digital -->
                    <td>
                        <span class="queue-number" style="font-size: 1.2rem; letter-spacing: 1px;">
                            <?= esc($rm_sensor) ?>
                        </span>
                    </td>
                    
                    <!-- Nama Pasien (Vokal disensor) -->
                    <td style="text-align: left !important;">
                        <div style="font-weight: 800; font-size: 1.3rem; color: #1e293b; text-transform: uppercase;">
                            <?= esc($nama_display) ?>
                        </div>
                    </td>
                    
                    <!-- Nama Dokter & Klinik (Digabung agar ringkas) -->
                    <td style="text-align: left !important;">
                        <div style="font-size: 1rem; font-weight: 600; color: #2563eb;">
                            <i class="material-icons" style="font-size: 1rem; vertical-align: middle;">person</i> 
                            <?= esc($nm_dokter) ?>
                        </div>
                        <div style="font-size: 0.85rem; color: #64748b; margin-top: 4px;">
                            <i class="material-icons" style="font-size: 0.9rem; vertical-align: middle;">meeting_room</i> 
                            <?= esc($row['nm_poli']) ?>
                        </div>
                    </td>
                    
                    <!-- Status dengan Badge Modern -->
                    <td style="width: 25%; text-align: center;">
                        <?php if ($row['jam_validasi'] == '00:00:00' || $row['jam_validasi'] == null) : ?>
                            <!-- TAMPILAN PROSES -->
                            <div class="status-badge status-proses">
                                <i class="material-icons" style="margin-right: 8px; font-size: 1.8rem;">autorenew</i>
                                PROSES
                            </div>
                        <?php else : ?>
                            <!-- TAMPILAN SIAP AMBIL -->
                            <div class="status-badge status-siap">
                                <i class="material-icons" style="margin-right: 8px; font-size: 2rem;">check_circle</i>
                                TERVALIDASI
                            </div>
                            <div style="margin-top: 8px; font-weight: bold; color: #065f46; font-size: 1.1rem; background: rgba(255,255,255,0.5); border-radius: 5px; display: inline-block; padding: 2px 10px;">
                                JAM: <?= esc(substr($row['jam_validasi'], 0, 5)) ?>
                            </div>
                        <?php endif; ?>
                    </td>
                </tr>
            <?php endforeach; ?>
        </tbody>
    </table>
<?php else : ?>
    <div class="msg-empty">
        <div style="background: rgba(255,255,255,0.5); padding: 30px; border-radius: 20px; border: 1px dashed #cbd5e1;">
            <i class="material-icons" style="font-size: 4rem; color: #94a3b8;">hourglass_empty</i>
            <p style="color: #64748b; font-weight: 600; font-size: 1.2rem; margin-top: 10px;">Belum Ada Antrian</p>
        </div>
    </div>
<?php endif; ?>