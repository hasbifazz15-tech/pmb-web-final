```blade
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PMB UNSURYA</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #f4f6fa;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #172554;
            position: fixed;
            color: white;
            padding: 25px 15px;
            display: flex;
            flex-direction: column;
        }

        .sidebar a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 6px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #2563eb;
            color: white;
        }

        .sidebar-logout {
            margin-top: auto;
        }

        .sidebar-logout button {
            padding: 12px 15px;
            border-radius: 8px;
        }

        .main {
            margin-left: 250px;
            padding: 30px;
        }

        .stat-card {
            border: none;
            border-radius: 12px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(0,0,0,.04);
        }

        .stat-icon {
            font-size: 25px;
            color: #2563eb;
        }

        @media(max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 15px 8px;
            }

            .sidebar .menu-text,
            .sidebar .brand-text {
                display: none;
            }

            .sidebar a,
            .sidebar-logout button {
                text-align: center;
            }

            .main {
                margin-left: 70px;
                padding: 15px;
            }
        }
    </style>
</head>

<body>

<div class="sidebar">

    <h4 class="mb-4 text-center">
        <i class="bi bi-mortarboard"></i>
        <span class="brand-text">PMB UNSURYA</span>
    </h4>

    <small class="text-secondary menu-text">MENU UTAMA</small>

    <a href="{{ route('dashboard') }}" class="active trigger-loading">
        <i class="bi bi-grid"></i>
        <span class="menu-text"> Dashboard</span>
    </a>

    <a href="{{ route('mahasiswa.index', ['file' => $activeFile]) }}" class="trigger-loading">
        <i class="bi bi-people"></i>
        <span class="menu-text"> Data Mahasiswa</span>
    </a>

    <a href="{{ route('mahasiswa.create', ['file' => $activeFile]) }}" class="trigger-loading">
        <i class="bi bi-person-plus"></i>
        <span class="menu-text"> Tambah Mahasiswa</span>
    </a>

    <hr>

    <small class="text-secondary menu-text">PENGELOLAAN EXCEL</small>

    <a href="#" data-bs-toggle="modal" data-bs-target="#modalImportExcel">
        <i class="bi bi-file-earmark-excel"></i>
        <span class="menu-text"> Import Excel</span>
    </a>

    <a href="{{ route('mahasiswa.export', ['file' => $activeFile]) }}">
        <i class="bi bi-download"></i>
        <span class="menu-text"> Export Excel</span>
    </a>

    <hr>

    <a href="{{ route('mahasiswa.index', ['file' => $activeFile]) }}" class="trigger-loading">
        <i class="bi bi-table"></i>
        <span class="menu-text"> Cek Isi Excel</span>
    </a>

    <!-- LOGOUT -->
    <div class="sidebar-logout">
        <hr>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit" class="btn btn-danger w-100 text-start">
                <i class="bi bi-box-arrow-right"></i>
                <span class="menu-text"> Logout</span>
            </button>
        </form>
    </div>

</div>

<div class="main">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h3 class="fw-bold">Dashboard</h3>
            <p class="text-secondary mb-0">
                Sistem Informasi Penerimaan Mahasiswa Baru
            </p>
        </div>

        <div class="d-flex align-items-center gap-3">
            <form action="{{ route('dashboard') }}" method="GET" class="d-flex align-items-center gap-2">
                <label class="small text-secondary fw-semibold mb-0">File Aktif:</label>
                <select name="file" class="form-select form-select-sm"
                        onchange="showExcelLoading('Membuka File Excel...', 'Sedang membaca data dari ' + this.value); this.form.submit();">
                    @foreach($files as $f)
                        <option value="{{ $f['nama_file'] }}" {{ $activeFile === $f['nama_file'] ? 'selected' : '' }}>
                            {{ $f['nama_file'] }}
                        </option>
                    @endforeach
                </select>
            </form>

            <div class="text-end">
                <i class="bi bi-person-circle fs-3"></i>
                <div class="small">Administrator</div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0">{{ session('success') }}</div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger border-0">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="alert alert-primary border-0">
        <h5>Selamat datang di PMB UNSURYA</h5>
        <p class="mb-0">
            Sedang mengelola dokumen <strong>{{ $activeFile }}</strong>. Kelola data mahasiswa dan dokumen Excel melalui satu sistem.
        </p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-secondary mb-1">Total Mahasiswa</p>
                        <h3 class="fw-bold">{{ $total_mahasiswa ?? 0 }}</h3>
                    </div>
                    <i class="bi bi-people stat-icon"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-secondary mb-1">Data dengan Foto</p>
                        <h3 class="fw-bold">{{ $total_foto ?? 0 }}</h3>
                    </div>
                    <i class="bi bi-image stat-icon"></i>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-secondary mb-1">File Excel</p>
                        <h3 class="fw-bold">{{ $total_file_excel ?? 0 }}</h3>
                    </div>
                    <i class="bi bi-file-earmark-excel stat-icon"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-3">Aktivitas Pengelolaan</h5>

            <div class="row g-3">

                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <i class="bi bi-table fs-3 text-info"></i>
                        <h6 class="mt-2">Data Mahasiswa (Excel)</h6>
                        <p class="text-secondary small">
                            Lihat &amp; cari seluruh baris mahasiswa dari {{ $activeFile }}.
                        </p>
                        <a href="{{ route('mahasiswa.index', ['file' => $activeFile]) }}" class="btn btn-info text-white btn-sm trigger-loading">
                            Lihat Tabel Data
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <i class="bi bi-person-plus fs-3 text-primary"></i>
                        <h6 class="mt-2">Tambah Mahasiswa</h6>
                        <p class="text-secondary small">
                            Masukkan data mahasiswa baru beserta foto KTM.
                        </p>
                        <a href="{{ route('mahasiswa.create', ['file' => $activeFile]) }}" class="btn btn-primary btn-sm trigger-loading">
                            Buka Form
                        </a>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="border rounded p-3 h-100">
                        <i class="bi bi-file-earmark-excel fs-3 text-success"></i>
                        <h6 class="mt-2">Kelola Excel</h6>
                        <p class="text-secondary small">
                            Import file baru atau export {{ $activeFile }}.
                        </p>
                        <div class="d-flex gap-2">
                            <button type="button" class="btn btn-outline-success btn-sm" data-bs-toggle="modal" data-bs-target="#modalImportExcel">
                                Import
                            </button>
                            <a href="{{ route('mahasiswa.export', ['file' => $activeFile]) }}" class="btn btn-success btn-sm">
                                Export
                            </a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- Preview Foto & Data Mahasiswa dari Excel -->
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h5 class="fw-bold mb-0">Preview Data &amp; Foto Mahasiswa ({{ $activeFile }})</h5>
                    <small class="text-secondary">Menampilkan maksimal 50 data pertama dari seluruh sheet</small>
                </div>
                <a href="{{ route('mahasiswa.index', ['file' => $activeFile]) }}" class="btn btn-outline-primary btn-sm trigger-loading">
                    Lihat Semua ({{ $total_mahasiswa ?? 0 }})
                </a>
            </div>

            <div class="table-responsive" style="max-height: 480px;">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light sticky-top">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Sheet</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                            <th>Almet</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse(array_slice($mahasiswas ?? [], 0, 50) as $mhs)
                            <tr>
                                <td>{{ $mhs['no'] }}</td>
                                <td>
                                    @if(!empty($mhs['foto_url']))
                                        <a href="{{ $mhs['foto_url'] }}" target="_blank" title="Klik untuk perbesar foto">
                                            <img src="{{ $mhs['foto_url'] }}" alt="Foto {{ $mhs['nama'] }}"
                                                 class="rounded border shadow-sm"
                                                 style="width: 48px; height: 60px; object-fit: cover;">
                                        </a>
                                    @else
                                        <span class="badge bg-light text-secondary border">Tanpa Foto</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-secondary">{{ $mhs['sheet'] }}</span></td>
                                <td class="fw-semibold">{{ $mhs['nim'] }}</td>
                                <td>{{ $mhs['nama'] }}</td>
                                <td>{{ $mhs['prodi'] }}</td>
                                <td><span class="badge bg-info text-dark">{{ $mhs['almet'] }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada data mahasiswa di file ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <p class="text-secondary text-center mt-4 small">
        Sistem Informasi PMB UNSURYA
    </p>

</div>

<!-- Modal Import Excel -->
<div class="modal fade" id="modalImportExcel" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0">
            <form action="{{ route('mahasiswa.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="modal-header">
                    <h5 class="modal-title fw-bold">Import File Excel KTM</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label fw-semibold small">Pilih File Excel (.xlsx / .xls / .csv)</label>
                        <input type="file" name="file_excel" class="form-control" accept=".xlsx,.xls,.csv" required>
                    </div>
                    <div class="mb-2">
                        <label class="form-label fw-semibold small">Simpan ke File KTM (Opsional)</label>
                        <input type="text" name="target_file" class="form-control" placeholder="Kosongkan = buat file baru sesuai nama unggahan">
                        <div class="form-text">Isi <code>{{ $activeFile }}</code> jika ingin menggabung data ke file yang sedang aktif.</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-sm">Mulai Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@include('partials.loading-overlay')
</body>
</html>
```