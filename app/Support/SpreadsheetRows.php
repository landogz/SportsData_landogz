<?php

namespace App\Support;

use InvalidArgumentException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class SpreadsheetRows
{
    /**
     * @return list<array<string, string>>
     */
    public static function assocRows(UploadedFile $file): array
    {
        $ext = strtolower((string) $file->getClientOriginalExtension());
        if (! in_array($ext, ['xlsx', 'xls', 'csv', 'txt'], true)) {
            throw new InvalidArgumentException('Upload an Excel or CSV file.');
        }

        $path = $file->getRealPath();
        if (! $path) {
            throw new InvalidArgumentException('Could not read the upload.');
        }

        $reader = IOFactory::createReaderForFile($path);
        $reader->setReadDataOnly(true);
        $sheet = $reader->load($path)->getActiveSheet();
        $matrix = $sheet->toArray(null, true, true, false);
        if (empty($matrix)) {
            return [];
        }

        $header = array_map(static function ($h) {
            return strtolower(trim((string) $h));
        }, $matrix[0] ?? []);

        $rows = [];
        foreach (array_slice($matrix, 1) as $line) {
            if (! is_array($line)) {
                continue;
            }
            $assoc = [];
            $any = false;
            foreach ($header as $i => $key) {
                if ($key === '') {
                    continue;
                }
                $val = isset($line[$i]) ? trim((string) $line[$i]) : '';
                $assoc[$key] = $val;
                if ($val !== '') {
                    $any = true;
                }
            }
            if ($any) {
                $rows[] = $assoc;
            }
        }

        return $rows;
    }
}
