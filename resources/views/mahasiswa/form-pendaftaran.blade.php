<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Formulir Pendaftaran PMB</title>
    <style>
        * { box-sizing: border-box; }
        body {
            margin: 0;
            padding: 30px 15px;
            font-family: Arial, sans-serif;
            background: #f1f5f9;
            color: #1e293b;
        }
        .container {
            max-width: 850px;
            margin: auto;
            background: white;
            padding: 30px;
            border-radius: 14px;
            box-shadow: 0 5px 25px #0000000d;
        }
        h1 { margin-top: 0; color: #172554; }
        .grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 18px;
        }
        .field { margin-bottom: 18px; }
        label {
            display: block;
            margin-bottom: 7px;
            font-weight: 600;
        }
        input, select, textarea {
            width: 100%;
            padding: 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
        }
        textarea { min-height: 100px; resize: vertical; }
        .full { grid-column: 1 / -1; }
        button, .back {
            display: inline-block;
            border: 0;
            padding: 12px 20px;
            border-radius: 8px;
            background: #1e3a8a;
            color: white;
            text-decoration: none;
            cursor: pointer;
            font-size: 14px;
        }
        .back { background: #64748b; }
        .error { color: #dc2626; font-size: 13px; }
        .photo-preview {
            width: 150px;
            height: 180px;
            object-fit: cover;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            display: block;
            margin-bottom: 12px;
        }
        @media(max-width: 600px) {
            .grid { grid-template-columns: 1fr; }
            .full { grid-column: auto; }
        }
    </style>
</head>
<body>
<div class="container">
    <h1>Formulir Pendaftaran</h1>
    <p>Lengkapi data diri untuk melanjutkan pendaftaran.</p>

    @if($errors->any())
        <div style="color:#dc2626; margin-bottom:15px">
            Periksa kembali data yang kamu isi.
        </div>
    @endif

    <form method="POST" action="{{ route('mahasiswa.pendaftaran.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="grid">
            <div class="field full">
                <label>Nama Lengkap *</label>
                <input name="nama_lengkap" value="{{ old('nama_lengkap', $pendaftaran->nama_lengkap) }}" required>
                @error('nama_lengkap') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field full">
                <label>Pas Foto Calon Mahasiswa</label>

                @if($pendaftaran->foto)
                    <img
                        id="photoPreview"
                        class="photo-preview"
                        src="{{ asset('storage/' . $pendaftaran->foto) }}"
                        alt="Pas foto saat ini"
                    >
                @else
                    <img
                        id="photoPreview"
                        class="photo-preview"
                        src=""
                        alt="Preview foto"
                        style="display:none"
                    >
                @endif

                <input
                    type="file"
                    name="foto"
                    id="foto"
                    accept=".jpg,.jpeg,.png"
                >
                <small>Format JPG, JPEG, PNG. Maksimal 2 MB.</small>
                @error('foto') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>NIK</label>
                <input name="nik" maxlength="16" value="{{ old('nik', $pendaftaran->nik) }}">
                @error('nik') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>NISN</label>
                <input name="nisn" maxlength="10" value="{{ old('nisn', $pendaftaran->nisn) }}">
                @error('nisn') <div class="error">{{ $message }}</div> @enderror
            </div>

            <div class="field">
                <label>Tempat Lahir</label>
                <input name="tempat_lahir" value="{{ old('tempat_lahir', $pendaftaran->tempat_lahir) }}">
            </div>

            <div class="field">
                <label>Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pendaftaran->tanggal_lahir?->format('Y-m-d')) }}">
            </div>

            <div class="field">
                <label>Jenis Kelamin</label>
                <select name="jenis_kelamin">
                    <option value="">Pilih</option>
                    <option value="Laki-laki" @selected(old('jenis_kelamin', $pendaftaran->jenis_kelamin) == 'Laki-laki')>Laki-laki</option>
                    <option value="Perempuan" @selected(old('jenis_kelamin', $pendaftaran->jenis_kelamin) == 'Perempuan')>Perempuan</option>
                </select>
            </div>

            <div class="field">
                <label>Agama</label>
                <select name="agama">
                    <option value="">Pilih</option>
                    @foreach(['Islam','Kristen','Katolik','Hindu','Buddha','Konghucu'] as $agama)
                        <option value="{{ $agama }}" @selected(old('agama', $pendaftaran->agama) == $agama)>{{ $agama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label>Nomor HP</label>
                <input name="no_hp" value="{{ old('no_hp', $pendaftaran->no_hp) }}">
            </div>

            <div class="field full">
                <label>Alamat</label>
                <textarea name="alamat">{{ old('alamat', $pendaftaran->alamat) }}</textarea>
            </div>

            <div class="field full">
                <label>Asal Sekolah</label>
                <input name="asal_sekolah" value="{{ old('asal_sekolah', $pendaftaran->asal_sekolah) }}">
            </div>

            <div class="field">
                <label>Pilihan Program Studi 1</label>
                <input name="pilihan_prodi_1" value="{{ old('pilihan_prodi_1', $pendaftaran->pilihan_prodi_1) }}">
            </div>

            <div class="field">
                <label>Pilihan Program Studi 2</label>
                <input name="pilihan_prodi_2" value="{{ old('pilihan_prodi_2', $pendaftaran->pilihan_prodi_2) }}">
            </div>
        </div>

        <button type="submit">Simpan Pendaftaran</button>
        <a href="{{ route('mahasiswa.pendaftaran') }}" class="back">Kembali</a>
    </form>
</div>

<script>
    document.getElementById('foto').addEventListener('change', function(event) {
        const file = event.target.files[0];
        const preview = document.getElementById('photoPreview');

        if (file) {
            preview.src = URL.createObjectURL(file);
            preview.style.display = 'block';
        }
    });
</script>
</body>
</html>