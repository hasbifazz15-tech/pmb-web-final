<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Impor File Excel KTM - Langkah Awal</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light d-flex align-items-center min-vh-100">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card shadow-sm border-0">
                    <div class="card-body p-4">
                        <h4 class="mb-2 fw-bold">Impor File Excel KTM</h4>
                        <p class="text-muted small mb-4">
                            Belum ada file master KTM di sistem. Unggah file Excel (<code>.xlsx</code> / <code>.xls</code> / <code>.csv</code>) terlebih dahulu untuk memulai pendataan mahasiswa.
                        </p>

                        @if(session('warning'))
                            <div class="alert alert-warning small">{{ session('warning') }}</div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger small">
                                <ul class="mb-0 ps-3">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('mahasiswa.import') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="file_excel" class="form-label fw-semibold">Pilih File Excel Mahasiswa</label>
                                <input type="file" name="file_excel" id="file_excel" class="form-control" accept=".xlsx,.xls,.csv" required>
                            </div>

                            <div class="mb-4">
                                <label for="target_file" class="form-label fw-semibold">Nama File Penyimpanan (Opsional)</label>
                                <input type="text" name="target_file" id="target_file" class="form-control" placeholder="Contoh: ktm_gelombang_1.xlsx">
                                <div class="form-text">Kosongkan untuk memakai nama asli file yang diunggah.</div>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                Impor &amp; Mulai Pendataan
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @include('partials.loading-overlay')
</body>
</html>