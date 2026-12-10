<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Mahasiswa - PMB UNSURYA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 760px;">
        <div class="card-header bg-primary text-white py-3">
            <h4 class="mb-0 fw-bold">Tambah Mahasiswa</h4>
            <small>PMB Universitas Dirgantara Marsekal Suryadarma</small>
        </div>

        <div class="card-body p-4">

            @if(session('success'))
                <div class="alert alert-success border-0">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger border-0">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @php
                $selectedSheet = old('target_sheet', request('sheet', ''));
            @endphp

            <form action="{{ route('mahasiswa.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  id="formTambahMahasiswa">
                @csrf

                <!-- TAHAP 1: PILIH FILE EXCEL & SHEET TUJUAN TERLEBIH DAHULU -->
                <div class="p-3 mb-4 rounded border border-primary bg-primary bg-opacity-10">
                    <h6 class="fw-bold text-primary mb-3">
                        <i class="bi bi-1-circle-fill me-1"></i> Pilih File Excel &amp; Sheet Tujuan Terlebih Dahulu
                    </h6>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="selectFile" class="form-label fw-semibold small mb-1">File Excel KTM</label>
                            <select name="file" id="selectFile" class="form-select"
                                    data-create-url="{{ route('mahasiswa.create') }}"
                                    onchange="gantiFileKtm(this)">
                                @foreach($files as $f)
                                    <option value="{{ $f['nama_file'] }}" @selected($activeFile === $f['nama_file'])>
                                        {{ $f['nama_file'] }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label for="targetSheet" class="form-label fw-semibold small mb-1">Sheet Tujuan Penyimpanan <span class="text-danger">*</span></label>
                            <select name="target_sheet" id="targetSheet" class="form-select border-primary" required>
                                <option value="" disabled @selected($selectedSheet === '')>-- Pilih Sheet Tujuan --</option>
                                @foreach($sheets as $sheetName)
                                    <option value="{{ $sheetName }}" @selected($selectedSheet === $sheetName)>
                                        {{ $sheetName }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div id="sheetInfoBadge" class="mt-2 small {{ $selectedSheet !== '' ? 'text-success fw-semibold' : 'text-muted' }}">
                        @if($selectedSheet !== '')
                            <i class="bi bi-check-circle me-1"></i> Sheet aktif terpilih: <strong>{{ $selectedSheet }}</strong>. Silakan lengkapi biodata di bawah.
                        @else
                            <i class="bi bi-info-circle me-1"></i> Pilih salah satu sheet di atas untuk membuka formulir input data mahasiswa.
                        @endif
                    </div>
                </div>

                <!-- TAHAP 2: FORM BIODATA (TERBUKA SETELAH SHEET DIPILIH) -->
                <fieldset id="fieldsetBiodata"
                          @disabled($selectedSheet === '')
                          class="{{ $selectedSheet === '' ? 'opacity-50' : '' }}">

                    <h6 class="fw-bold text-dark mb-3">
                        <i class="bi bi-2-circle-fill text-primary me-1"></i> Lengkapi Data Mahasiswa
                    </h6>

                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label for="nim" class="form-label fw-semibold">NIM <span class="text-danger">*</span></label>
                            <input type="text" name="nim" id="nim" class="form-control"
                                   placeholder="Contoh: 241101001"
                                   value="{{ old('nim') }}" required>
                        </div>

                        <div class="col-md-7">
                            <label for="nama" class="form-label fw-semibold">Nama Lengkap Mahasiswa <span class="text-danger">*</span></label>
                            <input type="text" name="nama" id="nama" class="form-control"
                                   placeholder="Sesuai ijazah / KTP"
                                   value="{{ old('nama') }}" required>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="prodi" class="form-label fw-semibold">Program Studi <span class="text-danger">*</span></label>
                            <input type="text" name="prodi" id="prodi" list="listProdi" class="form-control"
                                   placeholder="Pilih atau ketik Program Studi"
                                   value="{{ old('prodi') }}" required>
                            <datalist id="listProdi">
                                <option value="Teknik Penerbangan S.1">
                                <option value="Teknik Elektro S.1">
                                <option value="Teknik Industri S.1">
                                <option value="Sistem Informasi S.1">
                                <option value="Manajemen Informatika D.3">
                                <option value="Manajemen S.1">
                                <option value="Akuntansi S.1">
                                <option value="Ilmu Hukum S.1">
                                <option value="Magister Hukum S.2">
                                <option value="Magister Manajemen S.2">
                            </datalist>
                        </div>

                        <div class="col-md-6">
                            <label for="jalurmasuk" class="form-label fw-semibold">Jalur Masuk <span class="text-danger">*</span></label>
                            <input type="text" name="jalurmasuk" id="jalurmasuk" list="listJalur" class="form-control"
                                   placeholder="Pilih atau ketik Jalur Masuk"
                                   value="{{ old('jalurmasuk') }}" required>
                            <datalist id="listJalur">
                                <option value="Reguler">
                                <option value="Karyawan">
                                <option value="Beasiswa">
                                <option value="Pindahan">
                                <option value="RPL">
                            </datalist>
                        </div>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-7">
                            <label for="hp" class="form-label fw-semibold">Nomor HP / WhatsApp <span class="text-danger">*</span></label>
                            <input type="tel" name="hp" id="hp" class="form-control"
                                   placeholder="Contoh: 081234567890"
                                   value="{{ old('hp') }}" required>
                        </div>

                        <div class="col-md-5">
                            <label for="almet" class="form-label fw-semibold">Ukuran Almamater <span class="text-danger">*</span></label>
                            <select name="almet" id="almet" class="form-select" required>
                                <option value="">-- Pilih Ukuran --</option>
                                @foreach(['S', 'M', 'L', 'XL', 'XXL', 'XXXL'] as $ukuran)
                                    <option value="{{ $ukuran }}" @selected(old('almet') === $ukuran)>
                                        {{ $ukuran }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="foto" class="form-label fw-semibold">Foto Mahasiswa (KTM)</label>
                        <div class="d-flex align-items-center gap-3">
                            <div class="w-100">
                                <input type="file" name="foto" id="foto" class="form-control"
                                       accept=".jpg,.jpeg,.png" onchange="previewFotoMahasiswa(this)">
                                <small class="text-muted">Format JPG, JPEG, atau PNG. Maksimal 5 MB.</small>
                            </div>
                            <img id="fotoPreview" src="#" alt="Preview Foto"
                                 class="rounded border d-none"
                                 style="width: 64px; height: 80px; object-fit: cover;">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between pt-2 border-top">
                        <a href="{{ route('dashboard', ['file' => $activeFile]) }}" class="btn btn-secondary trigger-loading">
                            <i class="bi bi-arrow-left me-1"></i> Kembali
                        </a>

                        <button type="submit" class="btn btn-primary px-4">
                            <i class="bi bi-save me-1"></i> Simpan Mahasiswa
                        </button>
                    </div>
                </fieldset>
            </form>

        </div>
    </div>
</div>

<script>
    const targetSheetSelect = document.getElementById('targetSheet');
    const fieldsetBiodata = document.getElementById('fieldsetBiodata');
    const sheetInfoBadge = document.getElementById('sheetInfoBadge');

    // Ganti file Excel KTM dan muat ulang daftar sheet
    function gantiFileKtm(selectEl) {
        if (typeof showExcelLoading === 'function') {
            showExcelLoading('Memuat Daftar Sheet...', 'Membaca sheet dari ' + selectEl.value);
        }
        window.location.href = selectEl.dataset.createUrl + '?file=' + encodeURIComponent(selectEl.value);
    }

    // Aktifkan form biodata otomatis begitu user memilih sheet
    targetSheetSelect.addEventListener('change', function () {
        if (this.value !== '') {
            fieldsetBiodata.disabled = false;
            fieldsetBiodata.classList.remove('opacity-50');
            sheetInfoBadge.className = 'mt-2 small text-success fw-semibold';
            sheetInfoBadge.innerHTML = '<i class="bi bi-check-circle me-1"></i> Sheet aktif terpilih: <strong>' + this.value + '</strong>. Silakan lengkapi biodata di bawah.';
            document.getElementById('nim').focus();
        }
    });

    // Preview foto & cek batas 5 MB sebelum dikirim
    function previewFotoMahasiswa(input) {
        const preview = document.getElementById('fotoPreview');
        if (!input.files || !input.files[0]) {
            preview.classList.add('d-none');
            return;
        }

        const file = input.files[0];
        if (file.size > 5 * 1024 * 1024) {
            alert('Ukuran foto melebihi 5 MB. Silakan pilih file foto yang lebih kecil.');
            input.value = '';
            preview.classList.add('d-none');
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }
</script>

@include('partials.loading-overlay')
</body>
</html>