<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard PMB Online</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f4f6fb;
            color: #1e293b;
        }

        .layout {
            display: flex;
            min-height: 100vh;
        }

        .sidebar {
            width: 250px;
            background: #14213d;
            color: white;
            padding: 28px 18px;
            display: flex;
            flex-direction: column;
            flex-shrink: 0;
        }

        .brand {
            font-size: 21px;
            font-weight: bold;
            padding: 0 12px;
            margin-bottom: 45px;
        }

        .brand span {
            color: #60a5fa;
        }

        .menu-title {
            color: #94a3b8;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 1.5px;
            padding: 0 12px;
            margin-bottom: 14px;
        }

        .menu a {
            display: block;
            color: #cbd5e1;
            text-decoration: none;
            padding: 13px 14px;
            border-radius: 9px;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .menu a.active,
        .menu a:hover {
            background: #263b61;
            color: white;
        }

        .sidebar-bottom {
            margin-top: auto;
            padding: 15px 12px 0;
            border-top: 1px solid #334155;
        }

        .sidebar-bottom form button {
            width: 100%;
            background: transparent;
            border: 0;
            color: #cbd5e1;
            text-align: left;
            padding: 10px 0;
            cursor: pointer;
            font-size: 14px;
        }

        .main {
            flex: 1;
            min-width: 0;
            padding: 30px 38px;
        }

        .topbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 35px;
            gap: 15px;
        }

        .topbar h2 {
            margin: 0;
            font-size: 20px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 12px;
            font-size: 13px;
            color: #475569;
        }

        .avatar {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            object-fit: cover;
            background: #dbeafe;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #1d4ed8;
            font-weight: bold;
            font-size: 17px;
        }

        .welcome {
            margin-bottom: 27px;
        }

        .welcome h1 {
            font-size: 27px;
            margin: 0 0 9px;
            color: #172554;
        }

        .welcome p {
            color: #64748b;
            margin: 0;
            font-size: 14px;
        }

        .stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: white;
            border-radius: 13px;
            padding: 22px;
            border: 1px solid #e8edf5;
        }

        .stat-label {
            font-size: 13px;
            color: #64748b;
            margin-bottom: 13px;
        }

        .stat-value {
            font-size: 21px;
            font-weight: bold;
            color: #172554;
        }

        .stat-icon {
            font-size: 22px;
            margin-bottom: 13px;
        }

        .content-grid {
            display: grid;
            grid-template-columns: 1.5fr 1fr;
            gap: 20px;
        }

        .card {
            background: white;
            border: 1px solid #e8edf5;
            border-radius: 13px;
            padding: 24px;
            margin-bottom: 20px;
        }

        .card h3 {
            margin: 0 0 20px;
            font-size: 16px;
            color: #172554;
        }

        .status {
            display: inline-block;
            padding: 7px 13px;
            border-radius: 20px;
            background: #fef3c7;
            color: #92400e;
            font-size: 12px;
            font-weight: bold;
        }

        .progress-info {
            display: flex;
            justify-content: space-between;
            font-size: 13px;
            margin-bottom: 10px;
        }

        .progress-track {
            width: 100%;
            height: 9px;
            background: #e2e8f0;
            border-radius: 20px;
            overflow: hidden;
        }

        .progress-bar {
            height: 100%;
            background: #2563eb;
            border-radius: 20px;
        }

        .muted {
            color: #64748b;
            font-size: 13px;
            line-height: 1.7;
        }

        .btn {
            display: inline-block;
            margin-top: 20px;
            padding: 12px 19px;
            background: #1d4ed8;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            font-size: 13px;
            font-weight: bold;
        }

        .btn:hover {
            background: #1e40af;
        }

        .timeline {
            border-left: 2px solid #e2e8f0;
            margin-left: 8px;
            padding-left: 20px;
        }

        .step {
            position: relative;
            margin-bottom: 24px;
        }

        .step:last-child {
            margin-bottom: 0;
        }

        .step::before {
            content: "";
            position: absolute;
            left: -27px;
            top: 3px;
            width: 11px;
            height: 11px;
            border-radius: 50%;
            background: #cbd5e1;
            border: 3px solid white;
            box-shadow: 0 0 0 1px #cbd5e1;
        }

        .step.active::before {
            background: #2563eb;
            box-shadow: 0 0 0 1px #2563eb;
        }

        .step strong {
            display: block;
            font-size: 13px;
            margin-bottom: 5px;
        }

        .step small {
            color: #94a3b8;
            font-size: 12px;
        }

        .success {
            color: #15803d;
            background: #dcfce7;
            padding: 12px 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        footer {
            color: #94a3b8;
            text-align: center;
            font-size: 12px;
            margin-top: 25px;
        }

        @media(max-width: 850px) {
            .sidebar {
                width: 200px;
            }

            .main {
                padding: 25px 20px;
            }

            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        @media(max-width: 600px) {
            .layout {
                display: block;
            }

            .sidebar {
                width: 100%;
                padding: 18px;
            }

            .brand {
                margin-bottom: 20px;
            }

            .menu {
                display: flex;
                flex-wrap: wrap;
                gap: 5px;
            }

            .menu-title,
            .sidebar-bottom {
                display: none;
            }

            .menu a {
                padding: 10px;
                font-size: 12px;
            }

            .main {
                padding: 22px 15px;
            }

            .stats {
                grid-template-columns: 1fr;
            }

            .welcome h1 {
                font-size: 22px;
            }
        }
    </style>
</head>

<body>

@php
    $fields = [
        $pendaftaran->nama_lengkap,
        $pendaftaran->nik,
        $pendaftaran->nisn,
        $pendaftaran->tempat_lahir,
        $pendaftaran->tanggal_lahir,
        $pendaftaran->jenis_kelamin,
        $pendaftaran->agama,
        $pendaftaran->no_hp,
        $pendaftaran->alamat,
        $pendaftaran->asal_sekolah,
        $pendaftaran->pilihan_prodi_1,
        $pendaftaran->pilihan_prodi_2,
        $pendaftaran->foto,
    ];

    $completed = collect($fields)->filter(fn($value) => filled($value))->count();
    $total = count($fields);
    $progress = round(($completed / $total) * 100);
    $status = strtoupper($pendaftaran->status ?? 'DRAFT');
@endphp

<div class="layout">

    <aside class="sidebar">
        <div class="brand">PMB<span> ONLINE</span></div>

        <div class="menu-title">Menu Utama</div>

        <nav class="menu">
            <a href="{{ route('mahasiswa.pendaftaran') }}" class="active">▦ &nbsp; Dashboard</a>
            <a href="{{ route('mahasiswa.pendaftaran.edit') }}">▤ &nbsp; Formulir Pendaftaran</a>
        </nav>

        <div class="sidebar-bottom">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">↪ &nbsp; Logout</button>
            </form>
        </div>
    </aside>

    <main class="main">

        <header class="topbar">
            <h2>Dashboard</h2>

            <div class="user-info">
                <div>
                    <strong>{{ Auth::user()->name }}</strong><br>
                    <span>{{ Auth::user()->email }}</span>
                </div>

                @if($pendaftaran->foto)
                    <img class="avatar" src="{{ asset('storage/' . $pendaftaran->foto) }}" alt="Foto profil">
                @else
                    <div class="avatar">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                @endif
            </div>
        </header>

        @if(session('success'))
            <div class="success">{{ session('success') }}</div>
        @endif

        <section class="welcome">
            <h1>Selamat datang, {{ Auth::user()->name }}!</h1>
            <p>Selamat datang di portal Penerimaan Mahasiswa Baru. Pantau proses pendaftaranmu di sini.</p>
        </section>

        <section class="stats">

            <div class="stat-card">
                <div class="stat-icon">📋</div>
                <div class="stat-label">Status Pendaftaran</div>
                <div class="stat-value">
                    <span class="status">{{ $status }}</span>
                </div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">📊</div>
                <div class="stat-label">Kelengkapan Data</div>
                <div class="stat-value">{{ $progress }}%</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon">👤</div>
                <div class="stat-label">Nama Pendaftar</div>
                <div class="stat-value" style="font-size:17px">
                    {{ $pendaftaran->nama_lengkap ?: 'Belum diisi' }}
                </div>
            </div>

        </section>

        <div class="content-grid">

            <section>
                <div class="card">
                    <h3>Kelengkapan Pendaftaran</h3>

                    <div class="progress-info">
                        <span class="muted">Progres pengisian formulir</span>
                        <strong>{{ $progress }}%</strong>
                    </div>

                    <div class="progress-track">
                        <div class="progress-bar" style="width: {{ $progress }}%"></div>
                    </div>

                    <p class="muted">
                        Lengkapi seluruh data diri dan unggah pas foto agar proses pendaftaran dapat dilanjutkan.
                    </p>

                    <a href="{{ route('mahasiswa.pendaftaran.edit') }}" class="btn">
                        Lengkapi Formulir →
                    </a>
                </div>

                <div class="card">
                    <h3>Informasi Pendaftaran</h3>

                    <p class="muted">
                        Pastikan data yang kamu masukkan sudah benar dan sesuai dengan dokumen identitas.
                        Setelah formulir lengkap, petugas dapat melakukan pemeriksaan data pendaftaran.
                    </p>
                </div>
            </section>

            <section>
                <div class="card">
                    <h3>Tahapan Pendaftaran</h3>

                    <div class="timeline">
                        <div class="step active">
                            <strong>Registrasi Akun</strong>
                            <small>Akun pendaftaran telah dibuat.</small>
                        </div>

                        <div class="step {{ $progress == 100 ? 'active' : '' }}">
                            <strong>Lengkapi Biodata</strong>
                            <small>Isi data diri dan unggah pas foto.</small>
                        </div>

                        <div class="step {{ in_array($status, ['MENUNGGU VERIFIKASI', 'DIVERIFIKASI', 'DITERIMA', 'DITOLAK']) ? 'active' : '' }}">
                            <strong>Verifikasi Berkas</strong>
                            <small>Pemeriksaan oleh petugas PMB.</small>
                        </div>

                        <div class="step {{ in_array($status, ['DITERIMA', 'DITOLAK']) ? 'active' : '' }}">
                            <strong>Pengumuman</strong>
                            <small>Informasi hasil seleksi.</small>
                        </div>
                    </div>
                </div>
            </section>

        </div>

        <footer>
            © {{ date('Y') }} PMB Online. Sistem Penerimaan Mahasiswa Baru.
        </footer>

    </main>
</div>

</body>
</html>