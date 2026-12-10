<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa Excel - PMB UNSURYA</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-4">

    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="fw-bold mb-0">Data Mahasiswa (Pembaca Semua Sheet Excel)</h4>
            <small class="text-muted">
                File: <strong>{{ $activeFile }}</strong> &bull;
                Total Terbaca: <strong>{{ count($mahasiswas) }}</strong> data dari {{ count($sheets) }} sheet
            </small>
        </div>

        <div class="d-flex flex-wrap gap-2">
            <!-- Dropdown Pilih File Excel KTM -->
            <form action="{{ route('mahasiswa.index') }}" method="GET" class="d-flex gap-2">
                <select name="file" class="form-select form-select-sm"
                        onchange="gantiFileIndex(this)">
                    @foreach($files as $f)
                        <option value="{{ $f['nama_file'] }}" @selected($activeFile === $f['nama_file'])>
                            {{ $f['nama_file'] }} ({{ $f['ukuran_kb'] }} KB)
                        </option>
                    @endforeach
                </select>
            </form>

            <a href="{{ route('dashboard', ['file' => $activeFile]) }}" class="btn btn-outline-secondary btn-sm trigger-loading">Dashboard</a>
            <a href="{{ route('mahasiswa.create', ['file' => $activeFile]) }}" class="btn btn-primary btn-sm trigger-loading">+ Tambah Mahasiswa</a>
            <a href="{{ route('mahasiswa.export', ['file' => $activeFile]) }}" class="btn btn-success btn-sm">Export Excel</a>
        </div>
    </div>

    <!-- Notifikasi Sukses / Error -->
    @if(session('success'))
        <div class="alert alert-success border-0">{{ session('success') }}</div>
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

    <!-- Filter Tab Sheet -->
    <div class="mb-3 d-flex flex-wrap gap-2 align-items-center">
        <span class="small fw-semibold text-secondary">Filter Sheet:</span>
        <a href="{{ route('mahasiswa.index', ['file' => $activeFile, 'sheet' => 'all']) }}"
           class="btn btn-sm trigger-loading {{ $activeSheet === 'all' ? 'btn-dark' : 'btn-outline-dark' }}">
            Semua Sheet ({{ count($sheets) }})
        </a>
        @foreach($sheets as $sName)
            <a href="{{ route('mahasiswa.index', ['file' => $activeFile, 'sheet' => $sName]) }}"
               class="btn btn-sm trigger-loading {{ $activeSheet === $sName ? 'btn-primary' : 'btn-outline-primary' }}">
                {{ $sName }}
            </a>
        @endforeach
    </div>

    <div class="card shadow-sm border-0">
        <div class="card-header bg-white py-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="fw-semibold">
                Menampilkan: {{ $activeSheet === 'all' ? 'Gabungan Seluruh Sheet' : 'Sheet ' . $activeSheet }}
            </span>
            <input type="text" id="searchInput" class="form-control form-control-sm w-auto" placeholder="Cari NIM / Nama / Prodi / Sheet...">
        </div>
        <div class="card-body p-0">
            <div class="table-responsive" style="max-height: 650px;">
                <table class="table table-hover table-striped mb-0 align-middle" id="tabelMahasiswa">
                    <thead class="table-dark sticky-top">
                        <tr>
                            <th>No</th>
                            <th>Foto</th>
                            <th>Sheet</th>
                            <th>NIM</th>
                            <th>Nama</th>
                            <th>Prodi</th>
                            <th>Jalur Masuk</th>
                            <th>No. HP</th>
                            <th>Almet</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($mahasiswas as $mhs)
                            <tr>
                                <td>{{ $mhs['no'] }}</td>
                                <td>
                                    @if(!empty($mhs['foto_url']))
                                        <a href="{{ $mhs['foto_url'] }}" target="_blank" title="Klik untuk perbesar foto {{ $mhs['nama'] }}">
                                            <img src="{{ $mhs['foto_url'] }}"
                                                 alt="Foto {{ $mhs['nama'] }}"
                                                 loading="lazy"
                                                 class="rounded border shadow-sm"
                                                 style="width: 50px; height: 64px; object-fit: cover;">
                                        </a>
                                    @elseif($mhs['has_foto'])
                                        <span class="badge bg-success">{{ $mhs['foto_info'] }}</span>
                                    @else
                                        <span class="badge bg-light text-muted border">Kosong</span>
                                    @endif
                                </td>
                                <td><span class="badge bg-secondary">{{ $mhs['sheet'] }}</span></td>
                                <td class="fw-semibold">{{ $mhs['nim'] }}</td>
                                <td>{{ $mhs['nama'] }}</td>
                                <td>{{ $mhs['prodi'] }}</td>
                                <td>{{ $mhs['jalurmasuk'] }}</td>
                                <td>{{ $mhs['hp'] }}</td>
                                <td><span class="badge bg-info text-dark">{{ $mhs['almet'] }}</span></td>
                                <td class="text-nowrap">
                                    <a href="{{ route('mahasiswa.edit', ['file' => $activeFile, 'sheet' => $mhs['sheet'], 'row' => $mhs['row']]) }}"
                                       class="btn btn-warning btn-sm trigger-loading">
                                        Edit
                                    </a>

                                    <form action="{{ route('mahasiswa.destroy') }}" method="POST" class="d-inline"
                                          data-nama="{{ $mhs['nama'] }}" data-nim="{{ $mhs['nim'] }}"
                                          onsubmit="return konfirmasiHapus(this)">
                                        @csrf
                                        @method('DELETE')
                                        <input type="hidden" name="file" value="{{ $activeFile }}">
                                        <input type="hidden" name="sheet" value="{{ $mhs['sheet'] }}">
                                        <input type="hidden" name="row" value="{{ $mhs['row'] }}">
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center text-muted py-4">Tidak ada data mahasiswa di sheet ini.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    function gantiFileIndex(selectEl) {
        if (typeof showExcelLoading === 'function') {
            showExcelLoading('Membuka File Excel...', 'Sedang membaca seluruh sheet dari ' + selectEl.value);
        }
        selectEl.form.submit();
    }

    function konfirmasiHapus(formEl) {
        const nama = formEl.dataset.nama || '';
        const nim = formEl.dataset.nim || '';
        if (!confirm('Hapus data mahasiswa ' + nama + ' (' + nim + ') dari file Excel?')) {
            return false;
        }
        if (typeof showExcelLoading === 'function') {
            showExcelLoading('Menghapus Data...', 'Sedang menghapus baris dari Excel...');
        }
        return true;
    }

    document.getElementById('searchInput').addEventListener('keyup', function () {
        const keyword = this.value.toLowerCase();
        const rows = document.querySelectorAll('#tabelMahasiswa tbody tr');
        rows.forEach(row => {
            row.style.display = row.textContent.toLowerCase().includes(keyword) ? '' : 'none';
        });
    });
</script>

@include('partials.loading-overlay')
</body>
</html>