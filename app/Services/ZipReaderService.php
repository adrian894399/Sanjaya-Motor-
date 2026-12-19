<?php

namespace App\Services;

use RuntimeException;

/**
 * Pure-PHP ZIP archive reader (STORE & DEFLATE via built-in zlib).
 * Works cleanly on Windows Laragon / XAMPP even when php_zip.dll is disabled.
 */
class ZipReaderService
{
    /**
     * Reads only the ZIP Central Directory metadata without decompressing file contents.
     *
     * @return array<int, array{name: string, method: int, comp_size: int, uncomp_size: int, local_offset: int}>
     */
    public function listEntries(string $zipPath): array
    {
        if (! is_file($zipPath) || ! is_readable($zipPath)) {
            throw new RuntimeException('File arsip ZIP tidak dapat dibaca.');
        }

        $fileSize = filesize($zipPath);
        if ($fileSize === false || $fileSize < 22) {
            throw new RuntimeException('File bukan arsip ZIP yang valid.');
        }

        $fh = fopen($zipPath, 'rb');
        if ($fh === false) {
            throw new RuntimeException('Gagal membuka file arsip ZIP.');
        }

        try {
            $eocd = $this->findEndOfCentralDirectory($fh, $fileSize);
            if ($eocd === null) {
                throw new RuntimeException('Struktur Central Directory ZIP tidak ditemukan.');
            }

            if ($eocd['cd_offset'] === 0xFFFFFFFF || $eocd['cd_size'] === 0xFFFFFFFF) {
                throw new RuntimeException('Format ZIP64 tidak didukung; gunakan file ZIP standar (< 4GB).');
            }

            fseek($fh, $eocd['cd_offset']);
            $cdData = $eocd['cd_size'] > 0 ? fread($fh, $eocd['cd_size']) : '';
            if ($cdData === false) {
                throw new RuntimeException('Gagal membaca direktori isi ZIP.');
            }

            $entries = [];
            $pos = 0;
            $len = strlen($cdData);

            while ($pos + 46 <= $len && substr($cdData, $pos, 4) === "PK\x01\x02") {
                $hdr = unpack(
                    'vverMade/vverNeed/vflag/vmethod/vmtime/vmdate/Vcrc/VcompSize/VuncompSize/vnameLen/vextraLen/vcommentLen/vdisk/vintAttr/VextAttr/VlocalOffset',
                    substr($cdData, $pos + 4, 42)
                );
                if ($hdr === false) {
                    break;
                }

                $rawName = substr($cdData, $pos + 46, $hdr['nameLen']);
                $pos += 46 + $hdr['nameLen'] + $hdr['extraLen'] + $hdr['commentLen'];

                $name = str_replace('\\', '/', $rawName);
                if (
                    $name === ''
                    || str_ends_with($name, '/')
                    || str_starts_with($name, '__MACOSX/')
                    || str_contains($name, '../')
                ) {
                    continue;
                }

                $entries[] = [
                    'name' => $name,
                    'method' => (int) $hdr['method'],
                    'comp_size' => (int) $hdr['compSize'],
                    'uncomp_size' => (int) $hdr['uncompSize'],
                    'local_offset' => (int) $hdr['localOffset'],
                ];
            }

            return $entries;
        } finally {
            fclose($fh);
        }
    }

    /**
     * Seeks directly to and extracts a single ZIP entry using metadata from listEntries().
     *
     * @param  array{name: string, method: int, comp_size: int, uncomp_size: int, local_offset: int}  $entry
     */
    public function extractEntry(string $zipPath, array $entry, int $maxBytes = 20_971_520): ?string
    {
        if ($entry['uncomp_size'] > $maxBytes) {
            return null;
        }

        $fh = fopen($zipPath, 'rb');
        if ($fh === false) {
            return null;
        }

        try {
            fseek($fh, $entry['local_offset']);
            $localHdr = fread($fh, 30);
            if ($localHdr === false || strlen($localHdr) < 30 || substr($localHdr, 0, 4) !== "PK\x03\x04") {
                return null;
            }

            $meta = unpack('vnameLen/vextraLen', substr($localHdr, 26, 4));
            if ($meta === false) {
                return null;
            }

            fseek($fh, $entry['local_offset'] + 30 + $meta['nameLen'] + $meta['extraLen']);
            $compressed = $entry['comp_size'] > 0 ? fread($fh, $entry['comp_size']) : '';
            if ($compressed === false) {
                return null;
            }

            if ($entry['method'] === 0) {
                return $compressed;
            }

            if ($entry['method'] === 8) {
                $inflated = @gzinflate($compressed);

                return $inflated === false ? null : $inflated;
            }

            return null;
        } finally {
            fclose($fh);
        }
    }

    /**
     * Convenience helper: extracts all entries matching an optional filename filter.
     *
     * @param  null|callable(string): bool  $filter
     * @return array<string, string>
     */
    public function readMatchingEntries(string $zipPath, ?callable $filter = null): array
    {
        $result = [];
        foreach ($this->listEntries($zipPath) as $entry) {
            if ($filter !== null && ! $filter($entry['name'])) {
                continue;
            }

            $content = $this->extractEntry($zipPath, $entry);
            if ($content !== null) {
                $result[$entry['name']] = $content;
            }
        }

        return $result;
    }

    /**
     * @param  resource  $fh
     * @return null|array{cd_size: int, cd_offset: int}
     */
    private function findEndOfCentralDirectory($fh, int $fileSize): ?array
    {
        $searchLen = min($fileSize, 65_557);
        fseek($fh, $fileSize - $searchLen);
        $tail = fread($fh, $searchLen);
        if ($tail === false) {
            return null;
        }

        $sigPos = strrpos($tail, "PK\x05\x06");
        if ($sigPos === false || $sigPos + 22 > strlen($tail)) {
            return null;
        }

        $eocd = unpack('vdisk/vcdDisk/ventriesDisk/ventriesTotal/VcdSize/VcdOffset/vcommentLen', substr($tail, $sigPos + 4, 18));
        if ($eocd === false) {
            return null;
        }

        return [
            'cd_size' => (int) $eocd['cdSize'],
            'cd_offset' => (int) $eocd['cdOffset'],
        ];
    }
}
