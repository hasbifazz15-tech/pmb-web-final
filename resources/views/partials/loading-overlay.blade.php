<!-- Global Loading Overlay Saat Membaca / Memproses Excel -->
<div id="excelLoadingOverlay" class="position-fixed top-0 start-0 w-100 h-100 d-none align-items-center justify-content-center"
     style="background: rgba(15, 23, 42, 0.65); backdrop-filter: blur(3px); z-index: 9999;">
    <div class="bg-white rounded-4 shadow-lg p-4 text-center mx-3" style="max-width: 360px; width: 100%;">
        <div class="spinner-border text-primary mb-3" style="width: 3rem; height: 3rem;" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
        <h6 id="excelLoadingTitle" class="fw-bold text-dark mb-1">Membaca File Excel...</h6>
        <p id="excelLoadingDesc" class="text-secondary small mb-0">
            Sedang memuat data mahasiswa dan foto dari dokumen Excel. Mohon tunggu sebentar.
        </p>
    </div>
</div>

<script>
    function showExcelLoading(title = 'Membaca File Excel...', desc = 'Sedang memuat data mahasiswa dari dokumen. Mohon tunggu sebentar.') {
        const overlay = document.getElementById('excelLoadingOverlay');
        if (!overlay) return;

        document.getElementById('excelLoadingTitle').textContent = title;
        document.getElementById('excelLoadingDesc').textContent = desc;
        overlay.classList.remove('d-none');
        overlay.classList.add('d-flex');
    }

    function hideExcelLoading() {
        const overlay = document.getElementById('excelLoadingOverlay');
        if (!overlay) return;

        overlay.classList.remove('d-flex');
        overlay.classList.add('d-none');
    }

    document.addEventListener('DOMContentLoaded', function () {
        // 1. Otomatis tampil saat form apa pun di-submit (Import Excel, Simpan Data, Ganti File)
        document.querySelectorAll('form').forEach(function (form) {
            form.addEventListener('submit', function () {
                const isImport = form.querySelector('input[type="file"][name="file_excel"]');
                if (isImport) {
                    showExcelLoading(
                        'Mengimpor File Excel...',
                        'Sedang memproses baris data dan foto di dalam file Excel. Jangan tutup halaman ini.'
                    );
                } else {
                    showExcelLoading(
                        'Memproses Data Excel...',
                        'Sedang membaca dan menyinkronkan data mahasiswa...'
                    );
                }
            });
        });

        // 2. Otomatis tampil saat mengklik link menu/tombol yang memuat data Excel (class="trigger-loading")
        document.querySelectorAll('a.trigger-loading').forEach(function (link) {
            link.addEventListener('click', function () {
                showExcelLoading(
                    'Membaca File Excel...',
                    'Sedang memuat isi tabel mahasiswa dari file Excel...'
                );
            });
        });
    });

    // Sembunyikan kembali jika pengguna menekan tombol Back di browser (bfcache)
    window.addEventListener('pageshow', function (event) {
        if (event.persisted) {
            hideExcelLoading();
        }
    });
</script>
