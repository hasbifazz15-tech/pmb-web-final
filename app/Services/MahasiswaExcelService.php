<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Cell\DataType;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Worksheet\Drawing;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MahasiswaExcelService
{
    private string $folderPath;
    private string $defaultFileName = 'ktm_test.xlsx';
    private string $sheetName = 'LapMhsAll';

    public function __construct()
    {
        $this->folderPath = storage_path('app/private/ktm');

        if (!File::exists($this->folderPath)) {
            File::makeDirectory($this->folderPath, 0755, true);
        }
    }

    public function hasAnyFile(): bool
    {
        return count($this->getValidXlsxPaths()) > 0;
    }

    private function getValidXlsxPaths(): array
    {
        $files = File::glob($this->folderPath . '/*.xlsx');
        return array_values(array_filter($files, fn ($path) => !str_starts_with(basename($path), '~$')));
    }

    public function listFiles(): array
    {
        return array_map(fn ($path) => [
            'nama_file' => basename($path),
            'ukuran_kb' => round(filesize($path) / 1024, 2),
            'diubah'    => date('Y-m-d H:i:s', filemtime($path)),
        ], $this->getValidXlsxPaths());
    }

    public function getSheetNames(?string $fileName = null): array
    {
        $excelPath = $this->resolveFilePath($fileName);
        if (!file_exists($excelPath)) {
            return [];
        }

        $cacheKey = 'ktm_sheets_' . md5($excelPath . filemtime($excelPath));

        return Cache::remember($cacheKey, 3600, function () use ($excelPath) {
            $reader = IOFactory::createReaderForFile($excelPath);
            return $reader->listWorksheetNames($excelPath);
        });
    }

    public function getAllData(?string $fileName = null, ?string $targetSheet = null): array
    {
        $excelPath = $this->resolveFilePath($fileName);
        if (!file_exists($excelPath)) {
            return [];
        }

        $activeFileName = basename($excelPath);
        $mtime = filemtime($excelPath);
        $cacheKey = 'ktm_data_' . md5($excelPath . '_' . $mtime);

        $allSheetsData = Cache::remember($cacheKey, 3600, function () use ($excelPath, $activeFileName) {
            @set_time_limit(300);
            @ini_set('memory_limit', '512M');
            $drawingPhotosBySheet = $this->extractAllPhotosUniversal($excelPath);

            $reader = IOFactory::createReaderForFile($excelPath);
            $reader->setReadDataOnly(true);
            $spreadsheet = $reader->load($excelPath);

            $grouped = [];

            foreach ($spreadsheet->getAllSheets() as $sheet) {
                $highestRow = $sheet->getHighestDataRow();
                $sheetTitle = $sheet->getTitle();
                $grouped[$sheetTitle] = [];

                if ($highestRow < 1) {
                    continue;
                }

                $map = $this->detectHeaderMap($sheet);
                $startRow = $map['header_row'] + 1;
                $photosInSheet = $drawingPhotosBySheet[$sheetTitle] ?? [];

                for ($r = $startRow; $r <= $highestRow; $r++) {
                    $nim  = trim((string) $sheet->getCell($map['nim'] . $r)->getValue());
                    $nama = trim((string) $sheet->getCell($map['nama'] . $r)->getValue());

                    if ($nim === '' && $nama === '') {
                        continue;
                    }

                    $noVal           = $map['no'] ? trim((string) $sheet->getCell($map['no'] . $r)->getValue()) : '';
                    $fotoCellText    = $map['foto'] ? trim((string) $sheet->getCell($map['foto'] . $r)->getValue()) : '';
                    $cachedPhotoName = $photosInSheet[$r] ?? null;
                    $hasFoto         = ($cachedPhotoName !== null) || ($fotoCellText !== '');

                    $grouped[$sheetTitle][] = [
                        'row'        => $r,
                        'no_sheet'   => is_numeric($noVal) ? (int) $noVal : '-',
                        'sheet'      => $sheetTitle,
                        'nim'        => $nim,
                        'nama'       => $nama,
                        'prodi'      => $map['prodi'] ? trim((string) $sheet->getCell($map['prodi'] . $r)->getValue()) : '-',
                        'jalurmasuk' => $map['jalur'] ? trim((string) $sheet->getCell($map['jalur'] . $r)->getValue()) : '-',
                        'hp'         => $map['hp'] ? trim((string) $sheet->getCell($map['hp'] . $r)->getValue()) : '-',
                        'almet'      => $map['almet'] ? trim((string) $sheet->getCell($map['almet'] . $r)->getValue()) : '-',
                        'has_foto'   => $hasFoto,
                        'foto_url'   => $cachedPhotoName
                            ? route('mahasiswa.photo', ['file' => $activeFileName, 'photo' => $cachedPhotoName])
                            : null,
                        'foto_info'  => $cachedPhotoName ? 'Ada Foto' : ($fotoCellText !== '' ? $fotoCellText : 'Kosong'),
                    ];
                }
            }

            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);

            return $grouped;
        });

        $result = [];
        $nomorGlobal = 1;

        if ($targetSheet && $targetSheet !== 'all' && isset($allSheetsData[$targetSheet])) {
            foreach ($allSheetsData[$targetSheet] as $rowItem) {
                $rowItem['no'] = $nomorGlobal++;
                $result[] = $rowItem;
            }
            return $result;
        }

        foreach ($allSheetsData as $sheetRows) {
            foreach ($sheetRows as $rowItem) {
                $rowItem['no'] = $nomorGlobal++;
                $result[] = $rowItem;
            }
        }

        return $result;
    }

    public function findRow(?string $fileName, string $sheetName, int $row): array
    {
        $excelPath = $this->resolveFilePath($fileName);
        if (!file_exists($excelPath)) {
            throw new \RuntimeException('File Excel tidak ditemukan.');
        }

        $reader = IOFactory::createReaderForFile($excelPath);
        $reader->setReadDataOnly(true);
        $spreadsheet = $reader->load($excelPath);

        if (!$spreadsheet->sheetNameExists($sheetName)) {
            throw new \RuntimeException("Sheet '{$sheetName}' tidak ditemukan.");
        }

        $sheet = $spreadsheet->getSheetByName($sheetName);
        $map = $this->detectHeaderMap($sheet);

        if ($row <= $map['header_row'] || $row > $sheet->getHighestDataRow()) {
            throw new \RuntimeException("Baris data ke-{$row} tidak valid.");
        }

        $nim  = trim((string) $sheet->getCell($map['nim'] . $row)->getValue());
        $nama = trim((string) $sheet->getCell($map['nama'] . $row)->getValue());

        if ($nim === '' && $nama === '') {
            throw new \RuntimeException("Data pada baris {$row} kosong.");
        }

        $item = [
            'file'       => basename($excelPath),
            'sheet'      => $sheetName,
            'row'        => $row,
            'nim'        => $nim,
            'nama'       => $nama,
            'prodi'      => $map['prodi'] ? trim((string) $sheet->getCell($map['prodi'] . $row)->getValue()) : '',
            'jalurmasuk' => $map['jalur'] ? trim((string) $sheet->getCell($map['jalur'] . $row)->getValue()) : '',
            'hp'         => $map['hp'] ? trim((string) $sheet->getCell($map['hp'] . $row)->getValue()) : '',
            'almet'      => $map['almet'] ? trim((string) $sheet->getCell($map['almet'] . $row)->getValue()) : '',
        ];

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        return $item;
    }

    public function storeSingle(array $data, ?UploadedFile $foto = null, ?string $fileName = null, ?string $targetSheet = null): array
    {
        $excelPath = $this->resolveFilePath($fileName);
        if (!file_exists($excelPath)) {
            throw new \RuntimeException('Belum ada file Excel KTM. Silakan impor file Excel terlebih dahulu.');
        }

        return Cache::lock('lock-ktm-' . md5($excelPath), 20)->block(15, function () use ($excelPath, $data, $foto, $targetSheet) {
            $photoPath = null;

            try {
                $spreadsheet = IOFactory::load($excelPath);
                $nimInput = trim($data['nim']);

                $this->ensureUniqueNim($spreadsheet, $nimInput);

                $sheet = ($targetSheet && $spreadsheet->sheetNameExists($targetSheet))
                    ? $spreadsheet->getSheetByName($targetSheet)
                    : $spreadsheet->getSheet(0);

                $map = $this->detectHeaderMap($sheet);
                $lastRow = $map['header_row'];

                for ($r = $map['header_row'] + 1; $r <= $sheet->getHighestDataRow(); $r++) {
                    $existingNim  = trim((string) $sheet->getCell($map['nim'] . $r)->getFormattedValue());
                    $existingNama = trim((string) $sheet->getCell($map['nama'] . $r)->getFormattedValue());
                    if ($existingNim !== '' || $existingNama !== '') {
                        $lastRow = $r;
                    }
                }

                $nextRow = $lastRow + 1;
                $lastNumber = ($lastRow > $map['header_row'] && $map['no'])
                    ? (int) $sheet->getCell($map['no'] . $lastRow)->getFormattedValue()
                    : 0;
                $nomorUrut = $lastNumber + 1;

                if ($map['no']) {
                    $sheet->setCellValue($map['no'] . $nextRow, $nomorUrut);
                }
                $this->writeRowCells($sheet, $map, $nextRow, $nimInput, $data);

                if ($foto) {
                    $photoPath = $this->attachDrawingToCell($sheet, $foto, ($map['foto'] ?? 'H') . $nextRow, $nextRow, $data['nama']);
                }

                $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
                $writer->save($excelPath);

                $sheetTitle = $sheet->getTitle();
                $spreadsheet->disconnectWorksheets();
                unset($spreadsheet);

                $this->invalidatePhotoIndex($excelPath);

                return [
                    'file'       => basename($excelPath),
                    'sheet'      => $sheetTitle,
                    'no'         => $nomorUrut,
                    'nim'        => $nimInput,
                    'nama'       => trim($data['nama']),
                    'prodi'      => trim($data['prodi']),
                    'jalurmasuk' => trim($data['jalurmasuk']),
                    'hp'         => trim($data['hp']),
                    'almet'      => trim($data['almet']),
                ];
            } finally {
                if ($photoPath) {
                    Storage::disk('local')->delete($photoPath);
                }
            }
        });
    }

    public function updateRow(?string $fileName, string $sheetName, int $row, array $data, ?UploadedFile $foto = null): array
    {
        $excelPath = $this->resolveFilePath($fileName);
        if (!file_exists($excelPath)) {
            throw new \RuntimeException('File Excel tidak ditemukan.');
        }

        return Cache::lock('lock-ktm-' . md5($excelPath), 20)->block(15, function () use ($excelPath, $sheetName, $row, $data, $foto) {
            $photoPath = null;

            try {
                $spreadsheet = IOFactory::load($excelPath);
                if (!$spreadsheet->sheetNameExists($sheetName)) {
                    throw new \RuntimeException("Sheet '{$sheetName}' tidak ditemukan.");
                }

                $nimInput = trim($data['nim']);
                $this->ensureUniqueNim($spreadsheet, $nimInput, $sheetName, $row);

                $sheet = $spreadsheet->getSheetByName($sheetName);
                $map = $this->detectHeaderMap($sheet);

                $this->writeRowCells($sheet, $map, $row, $nimInput, $data);

                if ($foto) {
                    $fotoCol = $map['foto'] ?? 'H';
                    $drawings = $sheet->getDrawingCollection();
                    foreach ($drawings as $idx => $existingDrawing) {
                        if ($existingDrawing->getCoordinates() === $fotoCol . $row) {
                            unset($drawings[$idx]);
                        }
                    }

                    $photoPath = $this->attachDrawingToCell($sheet, $foto, $fotoCol . $row, $row, $data['nama']);
                }

                $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
                $writer->save($excelPath);

                $spreadsheet->disconnectWorksheets();
                unset($spreadsheet);

                $this->invalidatePhotoIndex($excelPath);

                return [
                    'file'  => basename($excelPath),
                    'sheet' => $sheetName,
                    'nim'   => $nimInput,
                    'nama'  => trim($data['nama']),
                ];
            } finally {
                if ($photoPath) {
                    Storage::disk('local')->delete($photoPath);
                }
            }
        });
    }

    public function deleteRow(?string $fileName, string $sheetName, int $row): array
    {
        $excelPath = $this->resolveFilePath($fileName);
        if (!file_exists($excelPath)) {
            throw new \RuntimeException('File Excel tidak ditemukan.');
        }

        return Cache::lock('lock-ktm-' . md5($excelPath), 20)->block(15, function () use ($excelPath, $sheetName, $row) {
            $spreadsheet = IOFactory::load($excelPath);
            if (!$spreadsheet->sheetNameExists($sheetName)) {
                throw new \RuntimeException("Sheet '{$sheetName}' tidak ditemukan.");
            }

            $sheet = $spreadsheet->getSheetByName($sheetName);
            $map = $this->detectHeaderMap($sheet);

            if ($row <= $map['header_row'] || $row > $sheet->getHighestDataRow()) {
                throw new \RuntimeException("Baris data ke-{$row} tidak valid.");
            }

            $deletedNama = trim((string) $sheet->getCell($map['nama'] . $row)->getFormattedValue());
            $deletedNim  = trim((string) $sheet->getCell($map['nim'] . $row)->getFormattedValue());

            $drawings = $sheet->getDrawingCollection();
            foreach ($drawings as $idx => $existingDrawing) {
                preg_match('/\d+/', $existingDrawing->getCoordinates(), $matches);
                if (!empty($matches[0]) && (int) $matches[0] === $row) {
                    unset($drawings[$idx]);
                }
            }

            $sheet->removeRow($row, 1);

            if ($map['no']) {
                $nomor = 1;
                for ($r = $map['header_row'] + 1; $r <= $sheet->getHighestDataRow(); $r++) {
                    $nimVal  = trim((string) $sheet->getCell($map['nim'] . $r)->getFormattedValue());
                    $namaVal = trim((string) $sheet->getCell($map['nama'] . $r)->getFormattedValue());
                    if ($nimVal !== '' || $namaVal !== '') {
                        $sheet->setCellValue($map['no'] . $r, $nomor++);
                    }
                }
            }

            $writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
            $writer->save($excelPath);

            $spreadsheet->disconnectWorksheets();
            unset($spreadsheet);

            $this->invalidatePhotoIndex($excelPath);

            return [
                'file'  => basename($excelPath),
                'sheet' => $sheetName,
                'nim'   => $deletedNim,
                'nama'  => $deletedNama,
            ];
        });
    }

    public function getCachedPhotoPath(string $fileName, string $photoName): ?string
    {
        $safeFile  = $this->sanitizeFileName($fileName);
        $safePhoto = basename($photoName);
        $fullPath  = storage_path('app/private/ktm_photos/' . md5($safeFile) . DIRECTORY_SEPARATOR . $safePhoto);

        return file_exists($fullPath) ? $fullPath : null;
    }

    private function extractAllPhotosUniversal(string $excelPath): array
    {
        $result        = [];
        $safeFile      = basename($excelPath);
        $cacheDir      = storage_path('app/private/ktm_photos/' . md5($safeFile));
        $indexFile     = $cacheDir . DIRECTORY_SEPARATOR . 'index.json';
        $mtime         = (string) filemtime($excelPath);
        $parserVersion = 'v6_opt';

        if (file_exists($indexFile)) {
            $cached = json_decode(file_get_contents($indexFile), true);
            if (is_array($cached)
                && ($cached['mtime'] ?? '') === $mtime
                && ($cached['version'] ?? '') === $parserVersion
                && isset($cached['map'])) {
                return $cached['map'];
            }
        }

        if (!File::exists($cacheDir)) {
            File::makeDirectory($cacheDir, 0755, true);
        }

        $zip = new \ZipArchive();
        if ($zip->open($excelPath) !== true) {
            return $result;
        }

      $zipMediaFiles = [];
        for ($i = 0; $i < $zip->numFiles; $i++) {
            $entry = $zip->getNameIndex($i);
            if (str_starts_with($entry, 'xl/media/')) {
                $base = basename($entry);
                $zipMediaFiles[strtolower($base)] = $base;

                $dest = $cacheDir . DIRECTORY_SEPARATOR . $base;
                if (!file_exists($dest)) {
                    $stream = $zip->getStream($entry);
                    if ($stream !== false) {
                        $out = fopen($dest, 'wb');
                        if ($out !== false) {
                            stream_copy_to_stream($stream, $out);
                            fclose($out);
                        }
                        fclose($stream);
                    }
                }
            }
        }

        if (empty($zipMediaFiles)) {
            $zip->close();
            file_put_contents($indexFile, json_encode(['version' => $parserVersion, 'mtime' => $mtime, 'map' => []]));
            return [];
        }

        $wbRelsMap = $this->parseRelsMap($zip->getFromName('xl/_rels/workbook.xml.rels'));

        $sheetsInfo = [];
        $workbookXml = $zip->getFromName('xl/workbook.xml');
        if ($workbookXml && preg_match_all('/<sheet\b([^>]+)>/i', $workbookXml, $sheetTags)) {
            $seq = 1;
            foreach ($sheetTags[1] as $attrs) {
                $name = preg_match('/\bname="([^"]+)"/', $attrs, $nM)
                    ? html_entity_decode($nM[1], ENT_QUOTES | ENT_XML1)
                    : "Sheet{$seq}";
                $rId = preg_match('/\br:id="([^"]+)"/', $attrs, $rM) ? $rM[1] : '';
                $sheetsInfo[] = [
                    'name' => $name,
                    'file' => $wbRelsMap[$rId] ?? "sheet{$seq}.xml",
                ];
                $seq++;
            }
        }

        foreach ($sheetsInfo as $sInfo) {
            $sheetName    = $sInfo['name'];
            $sheetRelsXml = $zip->getFromName('xl/worksheets/_rels/' . $sInfo['file'] . '.rels');
            if (!$sheetRelsXml) {
                continue;
            }

            $drawingFiles = [];
            if (preg_match_all('/<Relationship\b([^>]+)>/i', $sheetRelsXml, $sRelTags)) {
                foreach ($sRelTags[1] as $attrs) {
                    if (str_contains($attrs, 'drawing') && preg_match('/\bTarget="([^"]+)"/', $attrs, $tM)) {
                        $drawingFiles[] = basename($tM[1]);
                    }
                }
            }

            foreach ($drawingFiles as $drawingFile) {
                $drawingXml     = $zip->getFromName('xl/drawings/' . $drawingFile);
                $drawingRelsXml = $zip->getFromName('xl/drawings/_rels/' . $drawingFile . '.rels');
                if (!$drawingXml || !$drawingRelsXml) {
                    continue;
                }

                $mediaMap = $this->parseRelsMap($drawingRelsXml);
                $dom = new \DOMDocument();
                if (!@$dom->loadXML($drawingXml)) {
                    continue;
                }

                $xpath   = new \DOMXPath($dom);
                $anchors = $xpath->query('//*[local-name()="twoCellAnchor" or local-name()="oneCellAnchor"]');

                if ($anchors) {
                    foreach ($anchors as $anchor) {
                        $fromRowList = $xpath->query('.//*[local-name()="from"]/*[local-name()="row"]', $anchor);
                        $blipList    = $xpath->query('.//*[local-name()="blip"]', $anchor);

                        if ($fromRowList->length === 0 || $blipList->length === 0) {
                            continue;
                        }

                        $excelRow = (int) $fromRowList->item(0)->textContent + 1;

                        /** @var \DOMElement $blipEl */
                        $blipEl  = $blipList->item(0);
                        $embedId = $blipEl->getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'embed')
                            ?: $blipEl->getAttribute('r:embed');

                        $rawMedia = $mediaMap[$embedId] ?? null;
                        if ($rawMedia && isset($zipMediaFiles[strtolower($rawMedia)])) {
                            $result[$sheetName][$excelRow] = $zipMediaFiles[strtolower($rawMedia)];
                        }
                    }
                }
            }
        }

        $cellImagesXml = $zip->getFromName('xl/cellimages.xml');
        $cellRelsXml   = $zip->getFromName('xl/_rels/cellimages.xml.rels');

        if ($cellImagesXml && $cellRelsXml) {
            $cellMediaMap = $this->parseRelsMap($cellRelsXml);
            $dispImgMap   = [];
            $domCell      = new \DOMDocument();

            if (@$domCell->loadXML($cellImagesXml)) {
                $xpCell   = new \DOMXPath($domCell);
                $cellImgs = $xpCell->query('//*[local-name()="cellImage"]');
                if ($cellImgs) {
                    foreach ($cellImgs as $cImg) {
                        $cNvPr = $xpCell->query('.//*[local-name()="cNvPr"]', $cImg);
                        $blip  = $xpCell->query('.//*[local-name()="blip"]', $cImg);
                        if ($cNvPr->length > 0 && $blip->length > 0) {
                            /** @var \DOMElement $nvEl */
                            $nvEl = $cNvPr->item(0);
                            /** @var \DOMElement $blEl */
                            $blEl = $blip->item(0);
                            $imgIdName = $nvEl->getAttribute('name');
                            $rEmbed = $blEl->getAttributeNS('http://schemas.openxmlformats.org/officeDocument/2006/relationships', 'embed')
                                ?: $blEl->getAttribute('r:embed');

                            if ($imgIdName !== '' && isset($cellMediaMap[$rEmbed])) {
                                $rawMedia = $cellMediaMap[$rEmbed];
                                if (isset($zipMediaFiles[strtolower($rawMedia)])) {
                                    $dispImgMap[$imgIdName] = $zipMediaFiles[strtolower($rawMedia)];
                                }
                            }
                        }
                    }
                }
            }

            if (!empty($dispImgMap)) {
                foreach ($sheetsInfo as $sInfo) {
                    $sheetXml = $zip->getFromName('xl/worksheets/' . $sInfo['file']);
                    if ($sheetXml && preg_match_all('/<c\b[^>]*\br="[A-Z]+(\d+)"[^>]*>.*?DISPIMG\(\s*&quot;([^"&]+)&quot;/is', $sheetXml, $cellMatches, PREG_SET_ORDER)) {
                        foreach ($cellMatches as $cm) {
                            $rNum  = (int) $cm[1];
                            $idKey = $cm[2];
                            if (isset($dispImgMap[$idKey])) {
                                $result[$sInfo['name']][$rNum] = $dispImgMap[$idKey];
                            }
                        }
                    }
                }
            }
        }

        $zip->close();

        file_put_contents($indexFile, json_encode([
            'version' => $parserVersion,
            'mtime'   => $mtime,
            'map'     => $result,
        ]));

        return $result;
    }

    public function getDashboardStats(?string $fileName = null): array
    {
        $files      = $this->listFiles();
        $activeFile = $fileName ?: ($files[0]['nama_file'] ?? 'ktm_test.xlsx');
        $mahasiswas = $this->getAllData($activeFile);
        $sheets     = $this->getSheetNames($activeFile);

        $totalFoto = count(array_filter($mahasiswas, fn ($m) => $m['has_foto']));

        return [
            'files'            => $files,
            'activeFile'       => $activeFile,
            'sheets'           => $sheets,
            'total_mahasiswa'  => count($mahasiswas),
            'total_foto'       => $totalFoto,
            'total_file_excel' => count($files),
            'mahasiswas'       => $mahasiswas,
        ];
    }

    public function importBulk(UploadedFile $importFile, ?string $targetFileName = null): array
    {
        $resolvedName = $targetFileName
            ? $this->sanitizeFileName($targetFileName)
            : pathinfo($importFile->getClientOriginalName(), PATHINFO_FILENAME) . '.xlsx';

        $excelPath = $this->resolveFilePath($resolvedName);

        return Cache::lock('lock-ktm-' . md5($excelPath), 30)->block(25, function () use ($excelPath, $importFile) {
            $isFileBaru = !file_exists($excelPath);

            if ($isFileBaru && strtolower($importFile->getClientOriginalExtension()) === 'xlsx') {
                File::copy($importFile->getRealPath(), $excelPath);

                $reader = IOFactory::createReaderForFile($excelPath);
                $reader->setReadDataOnly(true);
                $checkSpreadsheet = $reader->load($excelPath);
                $totalBaris = 0;

                foreach ($checkSpreadsheet->getAllSheets() as $checkSheet) {
                    if ($checkSheet->getHighestDataRow() < 1) {
                        continue;
                    }
                    $map = $this->detectHeaderMap($checkSheet);
                    for ($r = $map['header_row'] + 1; $r <= $checkSheet->getHighestDataRow(); $r++) {
                        $nim  = trim((string) $checkSheet->getCell($map['nim'] . $r)->getValue());
                        $nama = trim((string) $checkSheet->getCell($map['nama'] . $r)->getValue());
                        if ($nim !== '' || $nama !== '') {
                            $totalBaris++;
                        }
                    }
                }

                $jumlahSheet = $checkSpreadsheet->getSheetCount();
                $checkSpreadsheet->disconnectWorksheets();
                unset($checkSpreadsheet);

                $this->invalidatePhotoIndex($excelPath);

                return [
                    'file_aktif'      => basename($excelPath),
                    'status_file'     => "Berhasil mengimpor {$jumlahSheet} sheet sekaligus",
                    'total_berhasil'  => $totalBaris,
                    'total_dilewati'  => 0,
                    'detail_dilewati' => [],
                ];
            }

            $masterSpreadsheet = $isFileBaru
                ? $this->createNewTemplateSpreadsheet()
                : IOFactory::load($excelPath);

            $existingNims = [];
            foreach ($masterSpreadsheet->getAllSheets() as $ms) {
                $mMap = $this->detectHeaderMap($ms);
                for ($r = $mMap['header_row'] + 1; $r <= $ms->getHighestDataRow(); $r++) {
                    $nim = trim((string) $ms->getCell($mMap['nim'] . $r)->getFormattedValue());
                    if ($nim !== '') {
                        $existingNims[$nim] = true;
                    }
                }
            }

            $masterSheet = $masterSpreadsheet->getSheet(0);
            $masterMap   = $this->detectHeaderMap($masterSheet);
            $lastRow     = $masterMap['header_row'];

            for ($r = $masterMap['header_row'] + 1; $r <= $masterSheet->getHighestDataRow(); $r++) {
                if (trim((string) $masterSheet->getCell($masterMap['nim'] . $r)->getFormattedValue()) !== '') {
                    $lastRow = $r;
                }
            }

            $lastNumber = ($lastRow > $masterMap['header_row'] && $masterMap['no'])
                ? (int) $masterSheet->getCell($masterMap['no'] . $lastRow)->getFormattedValue()
                : 0;

            $importSpreadsheet = IOFactory::load($importFile->getRealPath());
            $berhasil = 0;
            $dilewati = [];

            foreach ($importSpreadsheet->getAllSheets() as $importSheet) {
                $importMap = $this->detectHeaderMap($importSheet);
                $sTitle = $importSheet->getTitle();

                for ($i = $importMap['header_row'] + 1; $i <= $importSheet->getHighestDataRow(); $i++) {
                    $nim  = trim((string) $importSheet->getCell($importMap['nim'] . $i)->getFormattedValue());
                    $nama = trim((string) $importSheet->getCell($importMap['nama'] . $i)->getFormattedValue());

                    if ($nim === '' && $nama === '') {
                        continue;
                    }
                    if ($nim === '' || $nama === '') {
                        $dilewati[] = "[{$sTitle}] Baris {$i}: NIM atau Nama kosong.";
                        continue;
                    }
                    if (isset($existingNims[$nim])) {
                        $dilewati[] = "[{$sTitle}] Baris {$i} ({$nim}): NIM sudah terdaftar.";
                        continue;
                    }

                    $lastRow++;
                    $lastNumber++;
                    $existingNims[$nim] = true;

                    $rowPayload = [
                        'nama'       => $nama,
                        'prodi'      => $importMap['prodi'] ? trim((string) $importSheet->getCell($importMap['prodi'] . $i)->getFormattedValue()) : '',
                        'jalurmasuk' => $importMap['jalur'] ? trim((string) $importSheet->getCell($importMap['jalur'] . $i)->getFormattedValue()) : '',
                        'hp'         => $importMap['hp'] ? trim((string) $importSheet->getCell($importMap['hp'] . $i)->getFormattedValue()) : '',
                        'almet'      => $importMap['almet'] ? trim((string) $importSheet->getCell($importMap['almet'] . $i)->getFormattedValue()) : '',
                    ];

                    if ($masterMap['no']) {
                        $masterSheet->setCellValue($masterMap['no'] . $lastRow, $lastNumber);
                    }
                    $this->writeRowCells($masterSheet, $masterMap, $lastRow, $nim, $rowPayload);

                    $berhasil++;
                }
            }

            $writer = IOFactory::createWriter($masterSpreadsheet, 'Xlsx');
            $writer->save($excelPath);

            $masterSpreadsheet->disconnectWorksheets();
            $importSpreadsheet->disconnectWorksheets();
            unset($masterSpreadsheet, $importSpreadsheet);

            $this->invalidatePhotoIndex($excelPath);

            return [
                'file_aktif'      => basename($excelPath),
                'status_file'     => $isFileBaru ? 'File KTM baru dibuat otomatis' : 'Digabung ke file KTM yang ada',
                'total_berhasil'  => $berhasil,
                'total_dilewati'  => count($dilewati),
                'detail_dilewati' => $dilewati,
            ];
        });
    }

    public function getExportFilePath(?string $fileName = null): string
    {
        $excelPath = $this->resolveFilePath($fileName);
        if (!file_exists($excelPath)) {
            throw new \RuntimeException('File Excel (' . basename($excelPath) . ') tidak ditemukan.');
        }

        return $excelPath;
    }

    private function parseRelsMap(string|false $relsXml): array
    {
        $map = [];
        if ($relsXml && preg_match_all('/<Relationship\b([^>]+)>/i', $relsXml, $tags)) {
            foreach ($tags[1] as $attrs) {
                if (preg_match('/\bId="([^"]+)"/', $attrs, $idM) && preg_match('/\bTarget="([^"]+)"/', $attrs, $tM)) {
                    $map[$idM[1]] = basename($tM[1]);
                }
            }
        }
        return $map;
    }

    private function ensureUniqueNim(Spreadsheet $spreadsheet, string $nimInput, ?string $ignoreSheet = null, ?int $ignoreRow = null): void
    {
        foreach ($spreadsheet->getAllSheets() as $checkSheet) {
            if ($checkSheet->getHighestDataRow() < 1) {
                continue;
            }
            $checkMap = $this->detectHeaderMap($checkSheet);
            for ($r = $checkMap['header_row'] + 1; $r <= $checkSheet->getHighestDataRow(); $r++) {
                if ($ignoreSheet !== null && $checkSheet->getTitle() === $ignoreSheet && $r === $ignoreRow) {
                    continue;
                }
                $existingNim = trim((string) $checkSheet->getCell($checkMap['nim'] . $r)->getFormattedValue());
                if ($existingNim !== '' && $existingNim === $nimInput) {
                    throw new \InvalidArgumentException("NIM {$nimInput} sudah terdaftar pada sheet '{$checkSheet->getTitle()}'.");
                }
            }
        }
    }

    private function writeRowCells(Worksheet $sheet, array $map, int $row, string $nim, array $data): void
    {
        $sheet->setCellValueExplicit($map['nim'] . $row, $nim, DataType::TYPE_STRING);
        $sheet->setCellValue($map['nama'] . $row, trim($data['nama']));
        if ($map['prodi']) {
            $sheet->setCellValue($map['prodi'] . $row, trim($data['prodi']));
        }
        if ($map['jalur']) {
            $sheet->setCellValue($map['jalur'] . $row, trim($data['jalurmasuk']));
        }
        if ($map['hp']) {
            $sheet->setCellValueExplicit($map['hp'] . $row, trim($data['hp']), DataType::TYPE_STRING);
        }
        if ($map['almet']) {
            $sheet->setCellValue($map['almet'] . $row, trim($data['almet']));
        }
    }

    private function attachDrawingToCell(Worksheet $sheet, UploadedFile $foto, string $coord, int $row, string $nama): string
    {
        $filename  = uniqid('mhs_') . '.' . $foto->getClientOriginalExtension();
        $photoPath = $foto->storeAs('temp-mahasiswa', $filename, 'local');

        $drawing = new Drawing();
        $drawing->setName('Foto ' . $nama);
        $drawing->setDescription('Foto Mahasiswa');
        $drawing->setPath(Storage::disk('local')->path($photoPath));
        $drawing->setCoordinates($coord);
        $drawing->setHeight(65);
        $drawing->setWorksheet($sheet);

        $sheet->getRowDimension($row)->setRowHeight(55);

        return $photoPath;
    }

    private function invalidatePhotoIndex(string $excelPath): void
    {
        $indexFile = storage_path('app/private/ktm_photos/' . md5(basename($excelPath)) . '/index.json');
        if (file_exists($indexFile)) {
            @unlink($indexFile);
        }
    }

    private function detectHeaderMap(Worksheet $sheet): array
    {
        $highestCol = $sheet->getHighestDataColumn();
        $maxScanRow = min(15, $sheet->getHighestDataRow());

        for ($r = 1; $r <= $maxScanRow; $r++) {
            $found = [
                'header_row' => $r,
                'no'         => null,
                'nim'        => null,
                'nama'       => null,
                'prodi'      => null,
                'jalur'      => null,
                'hp'         => null,
                'almet'      => null,
                'foto'       => null,
            ];

            foreach (range('A', $highestCol) as $col) {
                $val = strtolower(trim((string) $sheet->getCell($col . $r)->getValue()));
                if ($val === '') {
                    continue;
                }

                if (in_array($val, ['no', 'no.', 'nomor'])) {
                    $found['no'] = $col;
                } elseif (str_contains($val, 'nim')) {
                    $found['nim'] = $col;
                } elseif (str_contains($val, 'nama')) {
                    $found['nama'] = $col;
                } elseif (str_contains($val, 'prodi')) {
                    $found['prodi'] = $col;
                } elseif (str_contains($val, 'jalur')) {
                    $found['jalur'] = $col;
                } elseif (str_contains($val, 'hp') || str_contains($val, 'telp') || str_contains($val, 'wa')) {
                    $found['hp'] = $col;
                } elseif (str_contains($val, 'almet') || str_contains($val, 'almamater')) {
                    $found['almet'] = $col;
                } elseif (str_contains($val, 'foto')) {
                    $found['foto'] = $col;
                }
            }

            if ($found['nim'] && $found['nama']) {
                return $found;
            }
        }

        return [
            'header_row' => 1,
            'no'         => 'A',
            'nim'        => 'B',
            'nama'       => 'C',
            'prodi'      => 'D',
            'jalur'      => 'E',
            'hp'         => 'F',
            'almet'      => 'G',
            'foto'       => 'H',
        ];
    }

    private function createNewTemplateSpreadsheet(): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle($this->sheetName);

        $headers = ['NO', 'nim', 'nama', 'prodi', 'jalurmasuk', 'hp', 'Almet', 'Foto'];
        $columns = ['A', 'B', 'C', 'D', 'E', 'F', 'G', 'H'];

        foreach ($headers as $index => $title) {
            $sheet->setCellValue($columns[$index] . '1', $title);
        }

        return $spreadsheet;
    }

    private function sanitizeFileName(?string $fileName): string
    {
        if (!$fileName || trim($fileName) === '') {
            return $this->defaultFileName;
        }

        $base = basename(trim($fileName));
        if (!str_ends_with(strtolower($base), '.xlsx')) {
            $base .= '.xlsx';
        }

        return $base;
    }

    private function resolveFilePath(?string $fileName): string
    {
        return $this->folderPath . DIRECTORY_SEPARATOR . $this->sanitizeFileName($fileName);
    }
}