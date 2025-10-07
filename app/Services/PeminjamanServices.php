<?php

namespace App\Services;

use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;

class PeminjamanServices
{
    private $filePath = 'peminjam.txt';

    public function getAllPeminjam(): Collection
    {
        if (!Storage::exists($this->filePath)) {
            return collect([]);
        }

        $fileContent = Storage::get($this->filePath);
        $lines = explode(PHP_EOL, trim($fileContent));

        $data = collect($lines)
            ->map(function ($line) {
                if (empty($line)) {
                    return null;
                }

                $attributes = explode('|', $line);
                return (object) [
                    'nama' => $attributes[0] ?? '',
                    'nik' => $attributes[1] ?? '',
                    'alamat' => $attributes[2] ?? '',
                    'kota' => $attributes[3] ?? '',
                    'hp' => $attributes[4] ?? '',
                    'pekerjaan' => $attributes[5] ?? '',
                    'tanggal_peminjaman' => $attributes[6] ?? '',
                ];
            })
            ->filter();

        return $data;
    }

    public function addPeminjam(array $data): void
    {
        $data['tanggal_peminjaman'] = now()->toDateTimeString();

        $line = implode('|', [$data['nama'], $data['nik'], $data['alamat'], $data['kota'], $data['hp'], $data['pekerjaan'], $data['tanggal_peminjaman']]);

        Storage::append($this->filePath, $line);
    }

    public function getDashboardData(): array
    {
        $peminjam = $this->getAllPeminjam();

        $totalPeminjam = $peminjam->count();

        $peminjamPerKota = $peminjam->groupBy('kota')->map->count();

        $riwayatTerakhir = $peminjam->sortByDesc('tanggal_peminjaman')->take(5);

        return [
            'totalPeminjam' => $totalPeminjam,
            'peminjamPerKota' => $peminjamPerKota,
            'riwayatTerakhir' => $riwayatTerakhir,
        ];
    }
    public function cekNIKSudahAda($nik)
    {
        $data = $this->getAllPeminjam();
        return collect($data)->contains('nik', $nik);
    }
}
