<?= $this->section('scripts') ?>
<script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
<script>
    let chart;

    $(document).ready(function() {
        $('.select2').select2({ theme: 'bootstrap-5', width: '100%' });
        initChart();
        loadData();
    });

    function initChart() {
        const options = {
            series: [],
            chart: { type: 'bar', height: 350, toolbar: { show: false } },
            plotOptions: { bar: { horizontal: true, borderRadius: 4 } },
            dataLabels: { enabled: false },
            colors: ['#667eea', '#2af598'],
            xaxis: { categories: [] },
            legend: { position: 'top' }
        };
        chart = new ApexCharts(document.querySelector("#doctorChart"), options);
        chart.render();
    }

    function loadData() {
        // ... (Logika AJAX Anda tetap sama, cukup update bagian success)
        $.ajax({
            url: '<?= base_url("waktu_tunggu/getdata") ?>',
            method: 'POST',
            data: {
                [csrfName]: csrfHash,
                tgl_awal: $('#tgl_awal').val(),
                tgl_akhir: $('#tgl_akhir').val(),
                kd_poli: $('#kd_poli').val(),
                kd_dokter: $('#kd_dokter').val()
            },
            success: function(response) {
                if(response.token) csrfHash = response.token;
                
                $('#avg_dokter').html(`${response.avg.dokter} <small class="fs-6">Menit</small>`);
                $('#avg_farmasi').html(`${response.avg.farmasi} <small class="fs-6">Menit</small>`);
                $('#total_records').text(response.data.length);

                renderBreakdown(response.breakdown);
                renderTable(response.data);
                updateChart(response.breakdown);
            }
        });
    }

    function renderBreakdown(breakdown) {
        let tbody = '';
        breakdown.forEach(row => {
            let colorDr = row.avg_dr > 60 ? 'text-danger fw-bold' : 'text-primary';
            tbody += `<tr>
                <td class="ps-3 fw-bold text-dark">${row.nm_dokter}</td>
                <td class="text-center">${row.jml_pasien}</td>
                <td class="text-center ${colorDr}">${row.avg_dr}'</td>
                <td class="text-center text-success">${row.avg_far}'</td>
            </tr>`;
        });
        $('#tableBreakdown tbody').html(tbody);
    }

    function updateChart(breakdown) {
        const names = breakdown.map(i => i.nm_dokter.substring(0, 15) + '...');
        const drWait = breakdown.map(i => i.avg_dr);
        const farWait = breakdown.map(i => i.avg_far);

        chart.updateSeries([
            { name: 'Rata Tunggu Dokter', data: drWait },
            { name: 'Rata Tunggu Farmasi', data: farWait }
        ]);
        chart.updateOptions({ xaxis: { categories: names } });
    }

    function renderTable(data) {
        let tbody = '';
        data.forEach(row => {
            // Logika Warna SPM
            const spmDrClass = row.tunggu_dokter > 60 ? 'bg-danger text-white' : 'bg-light text-dark';
            const spmFarClass = row.tunggu_farmasi > 45 ? 'bg-danger text-white' : 'bg-light text-dark';

            tbody += `<tr>
                <td class="fw-bold">${row.nm_pasien}</td>
                <td>${row.nm_poli}</td>
                <td>${row.nm_dokter}</td>
                <td class="text-center">${row.jam_reg.substring(0,5)}</td>
                <td class="text-center">${row.jam_dokter.substring(0,5)}</td>
                <td class="text-center text-muted">${row.jam_input_resep?.substring(0,5) || '-'}</td>
                <td class="text-center text-muted">${row.jam_validasi_resep?.substring(0,5) || '-'}</td>
                <td class="text-center fw-bold ${spmDrClass}">${row.tunggu_dokter} mnt</td>
                <td class="text-center fw-bold ${spmFarClass}">${row.tunggu_farmasi} mnt</td>
            </tr>`;
        });
        $('#tableWaktu tbody').html(tbody);
    }
</script>
<?= $this->endSection() ?>