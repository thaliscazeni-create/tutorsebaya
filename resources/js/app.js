import 'bootstrap';
import Swal from 'sweetalert2';
import DataTable from 'datatables.net-bs5';
import Chart from 'chart.js/auto';

// Tabel dengan class "datatable" otomatis punya pencarian dan halaman
document.querySelectorAll('table.datatable').forEach((table) => {
    new DataTable(table, {
        order: [],
        language: {
            search: 'Cari:',
            lengthMenu: '_MENU_ baris per halaman',
            info: '_START_ - _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(disaring dari _MAX_)',
            emptyTable: 'Belum ada data',
            zeroRecords: 'Data tidak ditemukan',
        },
    });
});

// Form dengan atribut data-confirm meminta konfirmasi dulu.
// Didengarkan di document agar tetap jalan pada baris hasil paging DataTables.
document.addEventListener('submit', (event) => {
    const form = event.target;
    if (!form.dataset.confirm) return;

    event.preventDefault();
    Swal.fire({
        title: form.dataset.confirm,
        icon: 'question',
        showCancelButton: true,
        confirmButtonText: 'Ya, lanjutkan',
        cancelButtonText: 'Batal',
    }).then((result) => {
        if (result.isConfirmed) form.submit();
    });
});

// Grafik batang: <canvas data-chart='{"labels":[],"values":[]}'>
document.querySelectorAll('canvas[data-chart]').forEach((canvas) => {
    const data = JSON.parse(canvas.dataset.chart);
    new Chart(canvas, {
        type: 'bar',
        data: {
            labels: data.labels,
            datasets: [{ label: 'Jumlah sesi', data: data.values, backgroundColor: '#0f766e' }],
        },
        options: {
            plugins: { legend: { display: false } },
            scales: { y: { beginAtZero: true, ticks: { precision: 0 } } },
        },
    });
});
