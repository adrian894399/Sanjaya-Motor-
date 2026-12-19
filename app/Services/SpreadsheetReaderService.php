<?php

namespace App\Services;

use RuntimeException;
use SimpleXMLElement;

/**
 * Reads tabular rows from .csv (auto-detecting delimiter & BOM) and .xlsx files.
 */
class SpreadsheetReaderService
{
    public function __construct(private readonly ZipReaderService $zipReader) {}

    /**
     * @return array<int, array<int, string>> Map of 1-based row number => 0-based column values
     */
    public function readRows(string $filePath, string $extension): array
    {
        $ext = strtolower(trim($extension, '. '));

        return match ($ext) {
            'xlsx' => $this->readXlsx($filePath),
            'csv', 'txt' => $this->readCsv($filePath),
            default => throw new RuntimeException("Format file .{$ext} tidak didukung. Gunakan .xlsx atau .csv."),
        };
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function readCsv(string $filePath): array
    {
        $content = file_get_contents($filePath);
        if ($content === false) {
            throw new RuntimeException('File CSV tidak dapat dibaca.');
        }

        // Strip UTF-8 BOM if saved from Microsoft Excel
        if (str_starts_with($content, "\xEF\xBB\xBF")) {
            $content = substr($content, 3);
        }

        // Respect Excel's explicit separator directive (e.g. "sep=;") on line 1
        $explicitDelimiter = null;
        if (preg_match('/^sep=(.)\r?\n/i', $content, $sepMatch) === 1) {
            $explicitDelimiter = $sepMatch[1];
            $content = substr($content, strlen($sepMatch[0]));
        }

        $delimiter = $explicitDelimiter ?? $this->detectCsvDelimiter($content);
        $stream = fopen('php://temp', 'r+b');
        if ($stream === false) {
            throw new RuntimeException('Gagal memproses stream CSV.');
        }

        try {
            fwrite($stream, $content);
            rewind($stream);

            $rows = [];
            $rowNum = 0;

            while (($cols = fgetcsv($stream, 0, $delimiter, '"', '\\')) !== false) {
                $rowNum++;
                $cleaned = array_map(static fn ($val): string => trim((string) $val), $cols);
                if (implode('', $cleaned) === '') {
                    continue;
                }
                $rows[$rowNum] = $cleaned;
            }

            return $rows;
        } finally {
            fclose($stream);
        }
    }

    private function detectCsvDelimiter(string $content): string
    {
        $lines = preg_split('/\r\n|\r|\n/', $content, 6) ?: [];
        $sample = '';
        foreach ($lines as $line) {
            if (trim($line) !== '') {
                $sample = $line;
                break;
            }
        }

        $counts = [
            ',' => substr_count($sample, ','),
            ';' => substr_count($sample, ';'),
            "\t" => substr_count($sample, "\t"),
        ];

        arsort($counts);
        $best = array_key_first($counts);

        return ($counts[$best] ?? 0) > 0 ? $best : ',';
    }

    /**
     * @return array<int, array<int, string>>
     */
    private function readXlsx(string $filePath): array
    {
        $entries = $this->zipReader->readMatchingEntries($filePath, static function (string $name): bool {
            return $name === 'xl/sharedStrings.xml'
                || (bool) preg_match('#^xl/worksheets/sheet\d+\.xml$#', $name);
        });

        $sheetKey = null;
        $sheetKeys = array_filter(array_keys($entries), static fn (string $k): bool => str_starts_with($k, 'xl/worksheets/sheet'));
        sort($sheetKeys, SORT_NATURAL);
        $sheetKey = $sheetKeys[0] ?? null;

        if ($sheetKey === null || ! isset($entries[$sheetKey])) {
            throw new RuntimeException('Worksheet utama tidak ditemukan di dalam file Excel (.xlsx).');
        }

        $sharedStrings = isset($entries['xl/sharedStrings.xml'])
            ? $this->parseSharedStrings($entries['xl/sharedStrings.xml'])
            : [];

        $xml = @simplexml_load_string($entries[$sheetKey]);
        if (! $xml instanceof SimpleXMLElement || ! isset($xml->sheetData)) {
            throw new RuntimeException('XML worksheet Excel rusak atau tidak dapat dibaca.');
        }

        $rows = [];
        foreach ($xml->sheetData->row as $rowNode) {
            $rowNum = (int) ($rowNode['r'] ?? (count($rows) + 1));
            $rowCells = [];
            $maxCol = -1;

            foreach ($rowNode->c as $cellNode) {
                $ref = (string) ($cellNode['r'] ?? '');
                $colLetters = preg_replace('/[0-9]+/', '', $ref) ?? '';
                $colIdx = $colLetters !== '' ? $this->columnLettersToIndex($colLetters) : ($maxCol + 1);
                $maxCol = max($maxCol, $colIdx);

                $type = (string) ($cellNode['t'] ?? '');
                $value = '';

                if ($type === 's') {
                    $idx = (int) ($cellNode->v ?? -1);
                    $value = $sharedStrings[$idx] ?? '';
                } elseif ($type === 'inlineStr') {
                    $value = (string) ($cellNode->is->t ?? '');
                } elseif (isset($cellNode->v)) {
                    $value = (string) $cellNode->v;
                }

                $rowCells[$colIdx] = trim($value);
            }

            if ($maxCol < 0) {
                continue;
            }

            $dense = [];
            for ($i = 0; $i <= $maxCol; $i++) {
                $dense[$i] = $rowCells[$i] ?? '';
            }

            if (implode('', $dense) !== '') {
                $rows[$rowNum] = $dense;
            }
        }

        return $rows;
    }

    /**
     * @return array<int, string>
     */
    private function parseSharedStrings(string $xmlContent): array
    {
        $xml = @simplexml_load_string($xmlContent);
        if (! $xml instanceof SimpleXMLElement) {
            return [];
        }

        $strings = [];
        foreach ($xml->si as $si) {
            if (isset($si->t)) {
                $strings[] = (string) $si->t;
            } else {
                $parts = '';
                foreach ($si->r as $run) {
                    $parts .= (string) ($run->t ?? '');
                }
                $strings[] = $parts;
            }
        }

        return $strings;
    }

    private function columnLettersToIndex(string $letters): int
    {
        $letters = strtoupper($letters);
        $index = 0;
        $length = strlen($letters);

        for ($i = 0; $i < $length; $i++) {
            $index = ($index * 26) + (ord($letters[$i]) - ord('A') + 1);
        }

        return $index - 1;
    }
}
