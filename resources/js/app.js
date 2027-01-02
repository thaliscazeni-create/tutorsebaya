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
            searchPlaceholder: 'Ketik kata kunci...',
            lengthMenu: '_MENU_ baris',
            info: 'Menampilkan _START_ - _END_ dari _TOTAL_ data',
            infoEmpty: 'Tidak ada data',
            infoFiltered: '(disaring dari _MAX_ data)',
            emptyTable: 'Belum ada data untuk ditampilkan',
            zeroRecords: 'Data tidak ditemukan',
            paginate: {
                previous: '‹',
                next: '›',
            },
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
        text: 'Pastikan tindakan ini sudah sesuai.',
        icon: 'question',
        showCancelButton: true,
        confirmButtonColor: '#0f766e',
        cancelButtonColor: '#64748b',
        confirmButtonText: 'Ya, lanjutkan',
        cancelButtonText: 'Batal',
        reverseButtons: true,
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
            datasets: [{
                label: 'Jumlah sesi',
                data: data.values,
                backgroundColor: '#0f766e',
                hoverBackgroundColor: '#0d9488',
                borderRadius: 8,
                maxBarThickness: 48,
            }],
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                x: { grid: { display: false } },
                y: {
                    beginAtZero: true,
                    ticks: { precision: 0 },
                    grid: { color: '#f1f5f9' },
                },
            },
        },
    });
});

// Tampilkan nama file yang dipilih pada input transkrip / file upload
document.querySelectorAll('[data-file-preview]').forEach((input) => {
    input.addEventListener('change', () => {
        const target = document.querySelector(input.dataset.filePreview);
        if (!target) return;
        target.textContent = input.files?.[0]?.name || 'Belum ada file dipilih';
    });
});
