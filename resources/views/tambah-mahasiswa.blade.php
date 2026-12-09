
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Tambah Mahasiswa - PMB UNSURYA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container py-5">
    <div class="card shadow mx-auto" style="max-width: 750px;">
        <div class="card-header bg-primary text-white">
            <h4 class="mb-0">Tambah Mahasiswa</h4>
            <small>PMB Universitas Dirgantara Marsekal Suryadarma</small>
        </div>

        <div class="card-body">

            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('mahasiswa.store') }}"
                  method="POST"
                  enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control"
                           value="{{ old('nim') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Mahasiswa</label>
                    <input type="text" name="nama" class="form-control"
                           value="{{ old('nama') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Program Studi</label>
                    <select name="prodi" class="form-select" required>
                        <option value="">Pilih Program Studi</option>
                        <option value="Teknik Penerbangan S.1">Teknik Penerbangan S.1</option>
                        <option value="Teknik Elektro S.1">Teknik Elektro S.1</option>
                        <option value="Teknik Industri S.1">Teknik Industri S.1</option>
                        <option value="Sistem Informasi S.1">Sistem Informasi S.1</option>
                        <option value="Manajemen S.1">Manajemen S.1</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jalur Masuk</label>
                    <select name="jalurmasuk" class="form-select" required>
                        <option value="">Pilih Jalur Masuk</option>
                        <option value="Reguler">Reguler</option>
                        <option value="Beasiswa">Beasiswa</option>
                        <option value="Pindahan">Pindahan</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nomor HP</label>
                    <input type="text" name="hp" class="form-control"
                           value="{{ old('hp') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Almamater</label>
                    <select name="almet" class="form-select" required>
                        <option value="">Pilih Ukuran</option>
                        <option value="S">S</option>
                        <option value="M">M</option>
                        <option value="L">L</option>
                        <option value="XL">XL</option>
                        <option value="XXL">XXL</option>
                    </select>
                </div>

                <div class="mb-4">
                    <label class="form-label">Foto Mahasiswa</label>
                    <input type="file" name="foto" class="form-control"
                           accept=".jpg,.jpeg,.png">
                    <small class="text-muted">Format JPG, JPEG, PNG. Maksimal 2 MB.</small>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        Kembali
                    </a>

                    <button type="submit" class="btn btn-primary">
                        Simpan Mahasiswa
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

</body>
</html>
