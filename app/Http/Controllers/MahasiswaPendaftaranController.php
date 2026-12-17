<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class MahasiswaPendaftaranController extends Controller
{
    public function index()
    {
        $pendaftaran = Auth::user()->pendaftaran;

        return view('mahasiswa.pendaftaran', compact('pendaftaran'));
    }

    public function edit()
    {
        $pendaftaran = Auth::user()->pendaftaran;

        return view('mahasiswa.form-pendaftaran', compact('pendaftaran'));
    }

    public function update(Request $request)
    {
        $pendaftaran = Auth::user()->pendaftaran;

        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'nik' => ['nullable', 'digits:16', Rule::unique('pendaftarans', 'nik')->ignore($pendaftaran->id)],
            'nisn' => ['nullable', 'digits:10', Rule::unique('pendaftarans', 'nisn')->ignore($pendaftaran->id)],
            'tempat_lahir' => ['nullable', 'string', 'max:255'],
            'tanggal_lahir' => ['nullable', 'date'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'agama' => ['nullable', 'string', 'max:50'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'asal_sekolah' => ['nullable', 'string', 'max:255'],
            'pilihan_prodi_1' => ['nullable', 'string', 'max:255'],
            'pilihan_prodi_2' => ['nullable', 'string', 'max:255'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        unset($validated['foto']);

        if ($request->hasFile('foto')) {
            if ($pendaftaran->foto) {
                Storage::disk('public')->delete($pendaftaran->foto);
            }

            $validated['foto'] = $request->file('foto')
                ->store('foto-pendaftar', 'public');
        }

        $pendaftaran->update($validated);

        return redirect()
            ->route('mahasiswa.pendaftaran')
            ->with('success', 'Data pendaftaran berhasil disimpan.');
    }
}