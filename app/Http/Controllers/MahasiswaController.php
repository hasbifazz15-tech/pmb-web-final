<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;

class MahasiswaController extends Controller
{
    public function create()
    {
        return view('tambah-mahasiswa');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|string|max:30',
            'nama' => 'required|string|max:255',
            'prodi' => 'required|string|max:255',
            'jalurmasuk' => 'required|string|max:100',
            'hp' => 'required|string|max:20',
            'almet' => 'required|string|max:10',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:5120',
        ]);

        $excelPath = storage_path('app/private/ktm_test.xlsx');

        if (!file_exists($excelPath)) {
            return back()->withErrors([
                'excel' => 'File Excel tidak ditemukan.'
            ])->withInput();
        }

        $photoPath = null;

        try {
            $spreadsheet = IOFactory::load($excelPath);
            $sheet = $spreadsheet->getSheetByName('LapMhsAll');

            if (!$sheet) {
                throw new \Exception('Sheet LapMhsAll tidak ditemukan.');
            }

            $lastRow = 1;

            for ($r = 2; $r <= $sheet->getHighestDataRow(); $r++) {
                $existingNim = trim(
                    (string) $sheet->getCell('B'.$r)->getValue()
                );

                if ($existingNim !== '') {
                    if ($existingNim === trim($request->nim)) {
                        return back()->withErrors([
                            'nim' => 'NIM sudah terdaftar.'
                        ])->withInput();
                    }

                    $lastRow = $r;
                }
            }

            $nextRow = $lastRow + 1;
            $lastNumber = (int) $sheet->getCell('A'.$lastRow)->getValue();

            $sheet->setCellValue('A'.$nextRow, $lastNumber + 1);
            $sheet->setCellValue('B'.$nextRow, $request->nim);
            $sheet->setCellValue('C'.$nextRow, $request->nama);
            $sheet->setCellValue('D'.$nextRow, $request->prodi);
            $sheet->setCellValue('E'.$nextRow, $request->jalurmasuk);
            $sheet->setCellValue('F'.$nextRow, $request->hp);
            $sheet->setCellValue('G'.$nextRow, $request->almet);

            if ($request->hasFile('foto')) {
                $photo = $request->file('foto');

                $filename = uniqid('mahasiswa_').'.'.$photo->getClientOriginalExtension();

                $photoPath = $photo->storeAs(
                    'temp-mahasiswa',
                    $filename,
                    'local'
                );

                $drawing = new Drawing();
                $drawing->setName('Foto '.$request->nama);
                $drawing->setDescription('Foto Mahasiswa');
                $drawing->setPath(
                    Storage::disk('local')->path($photoPath)
                );
                $drawing->setCoordinates('H'.$nextRow);
                $drawing->setHeight(65);
                $drawing->setWorksheet($sheet);

                $sheet->getRowDimension($nextRow)->setRowHeight(55);
            }

            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save($excelPath);

        } catch (\Throwable $e) {
            report($e);

            return back()->withErrors([
                'excel' => 'Gagal menyimpan Excel: '.$e->getMessage()
            ])->withInput();

        } finally {
            if ($photoPath) {
                Storage::disk('local')->delete($photoPath);
            }
        }

        return redirect()
            ->route('mahasiswa.create')
            ->with('success', 'Data mahasiswa berhasil disimpan ke Excel!');
    }
}
