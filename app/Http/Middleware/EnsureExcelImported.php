<?php

namespace App\Http\Middleware;

use App\Services\MahasiswaExcelService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureExcelImported
{
    public function __construct(
        private MahasiswaExcelService $excelService
    ) {}

    public function handle(Request $request, Closure $next): Response
    {
        if (!$this->excelService->hasAnyFile()) {
            if ($request->expectsJson() || $request->is('api/*')) {
                return response()->json([
                    'status'         => false,
                    'require_import' => true,
                    'message'        => 'Belum ada file Excel KTM. Silakan impor file Excel terlebih dahulu.',
                ], 428);
            }

            return redirect()
                ->route('mahasiswa.setup')
                ->with('warning', 'Silakan impor file Excel KTM terlebih dahulu sebelum mulai mendata mahasiswa.');
        }

        return $next($request);
    }
}