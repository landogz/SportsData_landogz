<?php

namespace App\Services\Twominutes4d;

use InvalidArgumentException;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

/**
 * Reads first worksheet of a 2 Mins .xlsx into header + string cell rows.
 */
class Twominutes4dXlsxReader
{
    /**
     * @return array{0: list<string>, 1: list<list<string>>}
     */
    public function read(string $path): array
    {
        if (! is_readable($path)) {
            throw new InvalidArgumentException('Unable to read Excel file.');
        }

        $spreadsheet = IOFactory::load($path);
        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = (int) $sheet->getHighestDataRow();
        $highestCol = Coordinate::columnIndexFromString($sheet->getHighestDataColumn());

        if ($highestRow < 2 || $highestCol < 5) {
            throw new InvalidArgumentException('Excel sheet has no usable 2Mins rows.');
        }

        $header = [];
        for ($col = 1; $col <= $highestCol; $col++) {
            $coord = Coordinate::stringFromColumnIndex($col) . '1';
            $header[] = trim((string) $sheet->getCell($coord)->getFormattedValue());
        }

        $rows = [];
        for ($row = 2; $row <= $highestRow; $row++) {
            $cells = [];
            $hasValue = false;
            for ($col = 1; $col <= $highestCol; $col++) {
                $coord = Coordinate::stringFromColumnIndex($col) . $row;
                $cell = $sheet->getCell($coord);
                $value = $cell->getValue();
                if ($value === null || $value === '') {
                    $cells[] = '';
                    continue;
                }
                $hasValue = true;
                if (ExcelDate::isDateTime($cell) && is_numeric($value)) {
                    try {
                        $cells[] = ExcelDate::excelToDateTimeObject((float) $value)->format('n/j/Y');
                    } catch (\Throwable $e) {
                        $cells[] = trim((string) $cell->getFormattedValue());
                    }
                    continue;
                }
                if (is_float($value) || is_int($value)) {
                    $cells[] = rtrim(rtrim(sprintf('%.8F', (float) $value), '0'), '.');
                    continue;
                }
                $cells[] = trim((string) $value);
            }
            if ($hasValue) {
                $rows[] = $cells;
            }
        }

        $spreadsheet->disconnectWorksheets();
        unset($spreadsheet);

        return [$header, $rows];
    }
}
