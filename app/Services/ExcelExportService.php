<?php

namespace App\Services;

use Symfony\Component\HttpFoundation\StreamedResponse;

class ExcelExportService
{
    /**
     * Menghasilkan file Excel (.xlsx) OOXML asli tanpa bergantung pada ekstensi php_zip.
     *
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, string|int|float|null>>  $rows
     * @param  array<int, string>  $columnTypes  'string'|'number'|'currency' per index kolom
     */
    public function download(
        string $filename,
        string $sheetTitle,
        string $reportHeading,
        array $headers,
        array $rows,
        array $columnTypes = []
    ): StreamedResponse {
        $xlsxBinary = $this->buildXlsxBinary($sheetTitle, $reportHeading, $headers, $rows, $columnTypes);
        $safeFilename = str_ends_with(strtolower($filename), '.xlsx') ? $filename : "{$filename}.xlsx";

        return response()->streamDownload(function () use ($xlsxBinary): void {
            echo $xlsxBinary;
        }, $safeFilename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Length' => (string) strlen($xlsxBinary),
            'Cache-Control' => 'max-age=0',
        ]);
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, string|int|float|null>>  $rows
     * @param  array<int, string>  $columnTypes
     */
    public function buildXlsxBinary(
        string $sheetTitle,
        string $reportHeading,
        array $headers,
        array $rows,
        array $columnTypes = []
    ): string {
        $safeSheet = preg_replace('/[:\\\\\/?\*\[\]]/', '', substr($sheetTitle, 0, 31)) ?: 'Laporan';

        $files = [
            '[Content_Types].xml' => $this->contentTypesXml(),
            '_rels/.rels' => $this->rootRelsXml(),
            'xl/workbook.xml' => $this->workbookXml($safeSheet),
            'xl/_rels/workbook.xml.rels' => $this->workbookRelsXml(),
            'xl/styles.xml' => $this->stylesXml(),
            'xl/worksheets/sheet1.xml' => $this->worksheetXml($reportHeading, $headers, $rows, $columnTypes),
        ];

        return $this->packZip($files);
    }

    /**
     * @param  array<int, string>  $headers
     * @param  array<int, array<int, string|int|float|null>>  $rows
     * @param  array<int, string>  $columnTypes
     */
    private function worksheetXml(string $reportHeading, array $headers, array $rows, array $columnTypes): string
    {
        $colCount = max(1, count($headers));
        $lastCol = $this->colLetter($colCount - 1);

        $widths = [];
        foreach ($headers as $idx => $head) {
            $widths[$idx] = mb_strlen($head) + 5;
        }
        foreach ($rows as $row) {
            foreach ($row as $idx => $val) {
                $len = mb_strlen((string) ($val ?? ''));
                $type = $columnTypes[$idx] ?? 'string';
                if ($type === 'currency') {
                    $len = max($len + 6, 18);
                }
                $widths[$idx] = max($widths[$idx] ?? 12, min(46, $len + 4));
            }
        }

        $colsXml = '<cols>';
        foreach ($widths as $idx => $width) {
            $colNum = $idx + 1;
            $colsXml .= "<col min=\"{$colNum}\" max=\"{$colNum}\" width=\"{$width}\" customWidth=\"1\"/>";
        }
        $colsXml .= '</cols>';

        $subtitle = 'SANJAYA MOTOR BANDUNG (Jl. Ibu Inggit Garnasih No. 147) — Diekspor: ' . now()->translatedFormat('d F Y H:i') . ' WIB | Total: ' . count($rows) . ' data';

        $sheetData = '<sheetData>';
        $sheetData .= '<row r="1" ht="26" customHeight="1">' . $this->inlineCell('A1', $reportHeading, 1) . '</row>';
        $sheetData .= '<row r="2" ht="18" customHeight="1">' . $this->inlineCell('A2', $subtitle, 2) . '</row>';
        $sheetData .= '<row r="3" ht="8" customHeight="1"/>';

        $sheetData .= '<row r="4" ht="26" customHeight="1">';
        foreach ($headers as $idx => $head) {
            $sheetData .= $this->inlineCell($this->colLetter($idx) . '4', $head, 3);
        }
        $sheetData .= '</row>';

        foreach ($rows as $rIdx => $row) {
            $rowNum = $rIdx + 5;
            $isEven = ($rIdx % 2) === 1;
            $sheetData .= "<row r=\"{$rowNum}\" ht=\"21\" customHeight=\"1\">";

            foreach ($headers as $cIdx => $unused) {
                $ref = $this->colLetter($cIdx) . $rowNum;
                $raw = $row[$cIdx] ?? '';
                $type = $columnTypes[$cIdx] ?? 'string';

                if ($type === 'currency' && is_numeric($raw)) {
                    $style = $isEven ? 9 : 6;
                    $sheetData .= "<c r=\"{$ref}\" s=\"{$style}\"><v>{$raw}</v></c>";
                } elseif ($type === 'number' && is_numeric($raw)) {
                    $style = $isEven ? 8 : 5;
                    $sheetData .= "<c r=\"{$ref}\" s=\"{$style}\"><v>{$raw}</v></c>";
                } else {
                    $style = $isEven ? 7 : 4;
                    $sheetData .= $this->inlineCell($ref, (string) $raw, $style);
                }
            }

            $sheetData .= '</row>';
        }
        $sheetData .= '</sheetData>';

        $merges = "<mergeCells count=\"2\"><mergeCell ref=\"A1:{$lastCol}1\"/><mergeCell ref=\"A2:{$lastCol}2\"/></mergeCells>";

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<sheetViews><sheetView tabSelected="1" workbookViewId="0">'
            . '<pane ySplit="4" topLeftCell="A5" activePane="bottomLeft" state="frozen"/>'
            . '</sheetView></sheetViews>'
            . '<sheetFormatPr defaultRowHeight="20"/>'
            . $colsXml
            . $sheetData
            . $merges
            . '</worksheet>';
    }

    private function inlineCell(string $ref, string $value, int $styleIndex): string
    {
        $escaped = htmlspecialchars($value, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return "<c r=\"{$ref}\" t=\"inlineStr\" s=\"{$styleIndex}\"><is><t xml:space=\"preserve\">{$escaped}</t></is></c>";
    }

    private function colLetter(int $index): string
    {
        $letter = '';
        $num = $index + 1;
        while ($num > 0) {
            $rem = ($num - 1) % 26;
            $letter = chr(65 + $rem) . $letter;
            $num = intdiv($num - 1, 26);
        }

        return $letter;
    }

    private function stylesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
            . '<numFmts count="2">'
            . '<numFmt numFmtId="164" formatCode="#,##0"/>'
            . '<numFmt numFmtId="165" formatCode="&quot;Rp &quot;#,##0"/>'
            . '</numFmts>'
            . '<fonts count="4">'
            . '<font><sz val="10"/><color rgb="FF0F172A"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="14"/><color rgb="FF1E3A8A"/><name val="Calibri"/></font>'
            . '<font><i/><sz val="9"/><color rgb="FF64748B"/><name val="Calibri"/></font>'
            . '<font><b/><sz val="10"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font>'
            . '</fonts>'
            . '<fills count="4">'
            . '<fill><patternFill patternType="none"/></fill>'
            . '<fill><patternFill patternType="gray125"/></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FF1E3A8A"/><bgColor indexed="64"/></patternFill></fill>'
            . '<fill><patternFill patternType="solid"><fgColor rgb="FFF8FAFC"/><bgColor indexed="64"/></patternFill></fill>'
            . '</fills>'
            . '<borders count="2">'
            . '<border><left/><right/><top/><bottom/><diagonal/></border>'
            . '<border>'
            . '<left style="thin"><color rgb="FFCBD5E1"/></left>'
            . '<right style="thin"><color rgb="FFCBD5E1"/></right>'
            . '<top style="thin"><color rgb="FFCBD5E1"/></top>'
            . '<bottom style="thin"><color rgb="FFCBD5E1"/></bottom>'
            . '<diagonal/>'
            . '</border>'
            . '</borders>'
            . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
            . '<cellXfs count="10">'
            . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
            . '<xf numFmtId="0" fontId="1" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="2" fillId="0" borderId="0" xfId="0" applyFont="1" applyAlignment="1"><alignment vertical="center"/></xf>'
            . '<xf numFmtId="0" fontId="3" fillId="2" borderId="1" xfId="0" applyFont="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="center" vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="49" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="164" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="165" fontId="0" fillId="0" borderId="1" xfId="0" applyNumberFormat="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="49" fontId="0" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment vertical="center" wrapText="1"/></xf>'
            . '<xf numFmtId="164" fontId="0" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '<xf numFmtId="165" fontId="0" fillId="3" borderId="1" xfId="0" applyNumberFormat="1" applyFill="1" applyBorder="1" applyAlignment="1"><alignment horizontal="right" vertical="center"/></xf>'
            . '</cellXfs>'
            . '</styleSheet>';
    }

    private function contentTypesXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
            . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
            . '<Default Extension="xml" ContentType="application/xml"/>'
            . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
            . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
            . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
            . '</Types>';
    }

    private function rootRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
            . '</Relationships>';
    }

    private function workbookXml(string $sheetTitle): string
    {
        $escaped = htmlspecialchars($sheetTitle, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
            . '<sheets><sheet name="' . $escaped . '" sheetId="1" r:id="rId1"/></sheets>'
            . '</workbook>';
    }

    private function workbookRelsXml(): string
    {
        return '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
            . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
            . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
            . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
            . '</Relationships>';
    }

    /**
     * Pure-PHP ZIP (method 0 STORE) builder so .xlsx works without php_zip extension.
     *
     * @param  array<string, string>  $entries
     */
    private function packZip(array $entries): string
    {
        $body = '';
        $centralDir = '';
        $offset = 0;

        foreach ($entries as $name => $content) {
            $crc = crc32($content);
            $len = strlen($content);
            $nameLen = strlen($name);

            $localHeader = pack('VvvvvvVVVvv', 0x04034B50, 20, 0, 0, 0, 0, $crc, $len, $len, $nameLen, 0) . $name;
            $body .= $localHeader . $content;

            $centralDir .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014B50, 20, 20, 0, 0, 0, 0,
                $crc, $len, $len, $nameLen, 0, 0, 0, 0, 0, $offset
            ) . $name;

            $offset += strlen($localHeader) + $len;
        }

        $count = count($entries);
        $eocd = pack('VvvvvVVv', 0x06054B50, 0, 0, $count, $count, strlen($centralDir), strlen($body), 0);

        return $body . $centralDir . $eocd;
    }
}
