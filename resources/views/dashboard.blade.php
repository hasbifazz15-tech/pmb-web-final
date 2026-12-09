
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

            .sidebar a {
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

    <a href="/" class="active">
        <i class="bi bi-grid"></i>
        <span class="menu-text"> Dashboard</span>
    </a>

    <a href="#">
        <i class="bi bi-people"></i>
        <span class="menu-text"> Data Mahasiswa</span>
    </a>

<a href="{{ route('mahasiswa.create') }}">
    <i class="bi bi-person-plus"></i>
    <span class="menu-text"> Tambah Mahasiswa</span>
</a>

    <hr>

    <small class="text-secondary menu-text">PENGELOLAAN EXCEL</small>

    <a href="#">
        <i class="bi bi-file-earmark-excel"></i>
        <span class="menu-text"> Import Excel</span>
    </a>

    <a href="#">
        <i class="bi bi-download"></i>
        <span class="menu-text"> Export Excel</span>
    </a>

    <hr>

    <a href="#">
        <i class="bi bi-gear"></i>
        <span class="menu-text"> Pengaturan</span>
    </a>

</div>

<div class="main">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Dashboard</h3>
            <p class="text-secondary mb-0">
                Sistem Informasi Penerimaan Mahasiswa Baru
            </p>
        </div>

        <div class="text-end">
            <i class="bi bi-person-circle fs-3"></i>
            <div class="small">Administrator</div>
        </div>
    </div>

    <div class="alert alert-primary border-0">
        <h5>Selamat datang di PMB UNSURYA</h5>
        <p class="mb-0">
            Kelola data mahasiswa dan dokumen Excel melalui satu sistem.
        </p>
    </div>

    <div class="row g-3 mb-4">

        <div class="col-md-4">
            <div class="card stat-card">
                <div class="d-flex justify-content-between">
                    <div>
                        <p class="text-secondary mb-1">Total Mahasiswa</p>
                        <h3 class="fw-bold">-</h3>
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
                        <h3 class="fw-bold">-</h3>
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
                        <h3 class="fw-bold">1</h3>
                    </div>
                    <i class="bi bi-file-earmark-excel stat-icon"></i>
                </div>
            </div>
        </div>

    </div>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">

            <h5 class="fw-bold mb-3">Aktivitas Pengelolaan</h5>

            <div class="row g-3">

                <div class="col-md-6">
                    <div class="border rounded p-3">
                        <i class="bi bi-person-plus fs-3 text-primary"></i>
                        <h6 class="mt-2">Tambah Mahasiswa</h6>
                        <p class="text-secondary small">
                            Masukkan data mahasiswa baru.
                        </p>
                       <a href="{{ route('mahasiswa.create') }}" class="btn btn-primary btn-sm">
    Buka Form
</a>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="border rounded p-3">
                        <i class="bi bi-file-earmark-excel fs-3 text-success"></i>
                        <h6 class="mt-2">Kelola Excel</h6>
                        <p class="text-secondary small">
                            Import dan export data mahasiswa.
                        </p>
                        <a href="#" class="btn btn-success btn-sm">
                            Kelola File
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </div>

    <p class="text-secondary text-center mt-4 small">
        Sistem Informasi PMB UNSURYA
    </p>

</div>

</body>
</html>
