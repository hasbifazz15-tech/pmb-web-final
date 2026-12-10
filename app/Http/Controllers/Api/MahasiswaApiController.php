<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\MahasiswaExcelService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class MahasiswaApiController extends Controller
{
    public function __construct(
        private MahasiswaExcelService $excelService
    ) {}

    /**
     * GET /api/mahasiswa/files
     * Mengecek apakah sudah ada file KTM & menampilkan daftar file yang tersedia
     */

    /**
     * GET /api/mahasiswa?file=nama_file.xlsx
     * Menampilkan seluruh data mahasiswa dari file Excel KTM yang dipilih
     */

    /**
     * POST /api/mahasiswa
     * Menambahkan 1 data mahasiswa baru + foto ke file Excel KTM aktif
     */
    

    /**
     * POST /api/mahasiswa/import
     * Mengimpor file Excel/CSV ke folder KTM dan langsung mengembalikan datanya
     */
    public function import(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
            'file_excel'  => 'required|file|mimes:xlsx,xls,csv|max:10240',
            'target_file' => 'nullable|string|max:100',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'File tidak valid.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $hasil = $this->excelService->importBulk(
                $request->file('file_excel'),
                $request->input('target_file')
            );

            $dataTerbaru = $this->excelService->getAllData($hasil['file_aktif']);

            return response()->json([
                'status'  => true,
                'message' => "Import berhasil ke {$hasil['file_aktif']} ({$hasil['total_berhasil']} data masuk).",
                'summary' => $hasil,
                'data'    => $dataTerbaru,
            ], 200);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'status'  => false,
                'message' => 'Gagal import: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * GET /api/mahasiswa/export?file=nama_file.xlsx
     * Mengunduh file Excel KTM yang dipilih
     */
    public function export(Request $request): BinaryFileResponse|JsonResponse
    {
        try {
            $files = $this->excelService->listFiles();
            $fileName = $request->query('file', $files[0]['nama_file'] ?? 'ktm_test.xlsx');
            $filePath = $this->excelService->getExportFilePath($fileName);

            return response()->download($filePath, basename($filePath), [
                'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 404);
        }
    }

    public function files(Request $request): JsonResponse
    {
        $files = $this->excelService->listFiles();
        $activeFile = $request->query('file', $files[0]['nama_file'] ?? 'ktm_test.xlsx');

        return response()->json([
            'status'       => true,
            'has_any_file' => $this->excelService->hasAnyFile(),
            'active_file'  => $activeFile,
            'sheets'       => $this->excelService->getSheetNames($activeFile),
            'files'        => $files,
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        try {
            $files = $this->excelService->listFiles();
            $fileName = $request->query('file', $files[0]['nama_file'] ?? 'ktm_test.xlsx');
            $targetSheet = $request->query('sheet', 'all');

            $data = $this->excelService->getAllData($fileName, $targetSheet);

            return response()->json([
                'status' => true,
                'file'   => $fileName,
                'sheet'  => $targetSheet,
                'sheets' => $this->excelService->getSheetNames($fileName),
                'total'  => count($data),
                'data'   => $data,
            ]);
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 500);
        }
    }
    
    public function store(Request $request): JsonResponse
    {
        $validator = Validator::make($request->all(), [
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

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Validasi gagal.',
                'errors'  => $validator->errors(),
            ], 422);
        }

        try {
            $files = $this->excelService->listFiles();
            $targetFile = $request->input('file', $files[0]['nama_file'] ?? 'ktm_test.xlsx');

            $hasil = $this->excelService->storeSingle(
                $validator->validated(),
                $request->file('foto'),
                $targetFile,
                $request->input('target_sheet')
            );

            return response()->json([
                'status'  => true,
                'message' => "Data mahasiswa berhasil disimpan ke sheet '{$hasil['sheet']}'.",
                'data'    => $hasil,
            ], 201);
        } catch (\InvalidArgumentException $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 409);
        } catch (\Throwable $e) {
            report($e);
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menyimpan: ' . $e->getMessage(),
            ], 500);
        }
    }
}