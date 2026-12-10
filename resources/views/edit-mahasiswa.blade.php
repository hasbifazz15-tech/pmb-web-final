<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Mahasiswa - PMB UNSURYA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow-sm border-0 mx-auto" style="max-width: 760px;">
        <div class="card-header bg-warning text-dark py-3">
            <h4 class="mb-0 fw-bold">Edit Data Mahasiswa</h4>
            <small>
                File: <strong>{{ $activeFile }}</strong> &bull;
                Sheet: <strong>{{ $mahasiswa['sheet'] }}</strong> (Baris {{ $mahasiswa['row'] }})
            </small>
        </div>

        <div class="card-body p-4">

            @if($errors->any())
                <div class="alert alert-danger border-0">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('mahasiswa.update') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <input type="hidden" name="file" value="{{ $activeFile }}">
                <input type="hidden" name="sheet" value="{{ $mahasiswa['sheet'] }}">
                <input type="hidden" name="row" value="{{ $mahasiswa['row'] }}">

                <div class="row g-3 mb-3">
                    <div class="col-md-5">
                        <label for="nim" class="form-label fw-semibold">NIM <span class="text-danger">*</span></label>
                        <input type="text" name="nim" id="nim" class="form-control"
                               value="{{ old('nim', $mahasiswa['nim']) }}" required>
                    </div>

                    <div class="col-md-7">
                        <label for="nama" class="form-label fw-semibold">Nama Lengkap Mahasiswa <span class="text-danger">*</span></label>
                        <input type="text" name="nama" id="nama" class="form-control"
                               value="{{ old('nama', $mahasiswa['nama']) }}" required>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-6">
                        <label for="prodi" class="form-label fw-semibold">Program Studi <span class="text-danger">*</span></label>
                        <input type="text" name="prodi" id="prodi" list="listProdi" class="form-control"
                               value="{{ old('prodi', $mahasiswa['prodi']) }}" required>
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
                               value="{{ old('jalurmasuk', $mahasiswa['jalurmasuk']) }}" required>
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
                               value="{{ old('hp', $mahasiswa['hp']) }}" required>
                    </div>

                    <div class="col-md-5">
                        <label for="almet" class="form-label fw-semibold">Ukuran Almamater <span class="text-danger">*</span></label>
                        <select name="almet" id="almet" class="form-select" required>
                            <option value="">-- Pilih Ukuran --</option>
                            @foreach(['S', 'M', 'L', 'XL', 'XXL', 'XXXL'] as $ukuran)
                                <option value="{{ $ukuran }}" @selected(old('almet', $mahasiswa['almet']) === $ukuran)>
                                    {{ $ukuran }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-4">
                    <label for="foto" class="form-label fw-semibold">Ganti Foto Mahasiswa (Opsional)</label>
                    <div class="d-flex align-items-center gap-3">
                        <div class="w-100">
                            <input type="file" name="foto" id="foto" class="form-control"
                                   accept=".jpg,.jpeg,.png" onchange="previewFotoEdit(this)">
                            <small class="text-muted">Biarkan kosong jika tidak ingin mengubah foto lama. Maksimal 5 MB.</small>
                        </div>
                        <img id="fotoPreviewEdit" src="#" alt="Preview Foto Baru"
                             class="rounded border d-none"
                             style="width: 64px; height: 80px; object-fit: cover;">
                    </div>
                </div>

                <div class="d-flex justify-content-between pt-2 border-top">
                    <a href="{{ route('mahasiswa.index', ['file' => $activeFile, 'sheet' => $mahasiswa['sheet']]) }}"
                       class="btn btn-secondary trigger-loading">
                        <i class="bi bi-arrow-left me-1"></i> Batal
                    </a>

                    <button type="submit" class="btn btn-warning fw-semibold px-4">
                        <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<script>
    function previewFotoEdit(input) {
        const preview = document.getElementById('fotoPreviewEdit');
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