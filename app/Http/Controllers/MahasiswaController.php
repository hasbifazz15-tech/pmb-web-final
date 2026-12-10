<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    private $excelService;

    public function __construct()
    {
        $this->excelService = app('App\Services\MahasiswaExcelService');
    }

    public function setup()
    {
        if ($this->excelService->hasAnyFile()) {
            return redirect()->route('mahasiswa.create');
        }

        return view('import-awal');
    }

    public function create(Request $request)
    {
        $files = $this->excelService->listFiles();
        $activeFile = $request->query('file', $files[0]['nama_file'] ?? 'ktm_test.xlsx');
        $sheets = $this->excelService->getSheetNames($activeFile);
        $mahasiswas = $this->excelService->getAllData($activeFile);

        return view('tambah-mahasiswa', compact('files', 'activeFile', 'sheets', 'mahasiswas'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'file'         => 'nullable|string|max:100',
            'target_sheet' => 'nullable|string|max:100',
            'nim'          => 'required|string|max:30',
            'nama'         => 'required|string|max:255',
            'prodi'        => 'required|string|max:255',
            'jalurmasuk'   => 'required|string|max:100',
            'hp'           => 'required|string|max:20',
            'almet'        => 'required|string|max:10',
            'foto'         => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        try {
            $hasil = $this->excelService->storeSingle(
                $validated,
                $request->file('foto'),
                $request->input('file'),
                $request->input('target_sheet')
            );

            return redirect()
                ->route('mahasiswa.create', [
                    'file'  => $hasil['file'],
                    'sheet' => $hasil['sheet'],
                ])
                ->with('success', "Mahasiswa {$hasil['nama']} ({$hasil['nim']}) berhasil ditambahkan ke sheet '{$hasil['sheet']}'.");
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['nim' => $e->getMessage()]);
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->withErrors(['error' => 'Gagal menyimpan ke Excel: ' . $e->getMessage()]);
        }
    }

    public function edit(Request $request)
    {
        try {
            $files = $this->excelService->listFiles();
            $activeFile = $request->query('file', $files[0]['nama_file'] ?? 'ktm_test.xlsx');
            $sheet = (string) $request->query('sheet');
            $row = (int) $request->query('row');

            $mahasiswa = $this->excelService->findRow($activeFile, $sheet, $row);

            return view('edit-mahasiswa', compact('files', 'activeFile', 'mahasiswa'));
        } catch (\Throwable $e) {
            return redirect()
                ->route('mahasiswa.index', ['file' => $request->query('file')])
                ->withErrors(['error' => $e->getMessage()]);
        }
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'file'       => 'required|string|max:100',
            'sheet'      => 'required|string|max:100',
            'row'        => 'required|integer|min:2',
            'nim'        => 'required|string|max:30',
            'nama'       => 'required|string|max:255',
            'prodi'      => 'required|string|max:255',
            'jalurmasuk' => 'required|string|max:100',
            'hp'         => 'required|string|max:20',
            'almet'      => 'required|string|max:10',
            'foto'       => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        try {
            $hasil = $this->excelService->updateRow(
                $validated['file'],
                $validated['sheet'],
                (int) $validated['row'],
                $validated,
                $request->file('foto')
            );

            return redirect()
                ->route('mahasiswa.index', ['file' => $hasil['file'], 'sheet' => $hasil['sheet']])
                ->with('success', "Data {$hasil['nama']} ({$hasil['nim']}) di sheet '{$hasil['sheet']}' berhasil diperbarui.");
        } catch (\InvalidArgumentException $e) {
            return back()->withInput()->withErrors(['nim' => $e->getMessage()]);
        } catch (\Throwable $e) {
            report($e);
            return back()->withInput()->withErrors(['error' => 'Gagal memperbarui data: ' . $e->getMessage()]);
        }
    }

    public function destroy(Request $request)
    {
        $request->validate([
            'file'  => 'required|string|max:100',
            'sheet' => 'required|string|max:100',
            'row'   => 'required|integer|min:2',
        ]);

        try {
            $hasil = $this->excelService->deleteRow(
                $request->input('file'),
                $request->input('sheet'),
                (int) $request->input('row')
            );

            return redirect()
                ->route('mahasiswa.index', ['file' => $hasil['file']])
                ->with('success', "Data {$hasil['nama']} ({$hasil['nim']}) dari sheet '{$hasil['sheet']}' berhasil dihapus.");
        } catch (\Throwable $e) {
            report($e);
            return back()->withErrors(['error' => 'Gagal menghapus data: ' . $e->getMessage()]);
        }
    }

    public function import(Request $request)
    {
        set_time_limit(300);

        $request->validate([
            'file_excel'  => 'required|file|mimes:xlsx,xls,csv|max:51200',
            'target_file' => 'nullable|string|max:100',
        ]);

        try {
            $hasil = $this->excelService->importBulk(
                $request->file('file_excel'),
                $request->input('target_file')
            );

            $pesan = "Import berhasil ke {$hasil['file_aktif']} ({$hasil['total_berhasil']} data masuk).";
            if ($hasil['total_dilewati'] > 0) {
                $pesan .= " {$hasil['total_dilewati']} baris dilewati karena NIM sudah ada/kosong.";
            }

            return redirect()
                ->route('dashboard', ['file' => $hasil['file_aktif']])
                ->with('success', $pesan);
        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors(['excel' => 'Gagal import: ' . $e->getMessage()]);
        }
    }

    public function export(Request $request)
    {
        try {
            $fileName = $request->query('file', 'ktm_test.xlsx');
            $filePath = $this->excelService->getExportFilePath($fileName);

            return response()->download($filePath, basename($filePath));
        } catch (\Throwable $e) {
            return back()->withErrors(['excel' => $e->getMessage()]);
        }
    }

    public function dashboard(Request $request)
    {
        $stats = $this->excelService->getDashboardStats($request->query('file'));

        return view('dashboard', $stats);
    }

    public function index(Request $request)
    {
        $files = $this->excelService->listFiles();
        $activeFile = $request->query('file', $files[0]['nama_file'] ?? 'ktm_test.xlsx');
        $activeSheet = $request->query('sheet', 'all');

        $sheets = $this->excelService->getSheetNames($activeFile);
        $mahasiswas = $this->excelService->getAllData($activeFile, $activeSheet);

        return view('data-mahasiswa', compact('files', 'activeFile', 'sheets', 'activeSheet', 'mahasiswas'));
    }

    public function photo(Request $request, string $photo)
    {
        $fileName = $request->query('file');

        if ($fileName) {
            $path = $this->excelService->getCachedPhotoPath($fileName, $photo);
            if ($path) {
                return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
            }
        }

        foreach ($this->excelService->listFiles() as $f) {
            $path = $this->excelService->getCachedPhotoPath($f['nama_file'], $photo);
            if ($path) {
                return response()->file($path, ['Cache-Control' => 'public, max-age=86400']);
            }
        }

        abort(404);
    }
}