<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\Alternative;
use App\Models\User;

class BordaService
{
    protected $topsisService;

    public function __construct(TopsisServices $topsisService)
    {
        $this->topsisService = $topsisService;
    }

    public function calculateGroupRanking()
    {
        // 1. Ambil semua User (DM)
        $dms = User::all(); // Pastikan ada 4 DM
        $alternatives = Alternatif::all();

        // Array untuk menampung total poin Borda setiap alternatif
        // Format: [alternative_id => total_poin]
        $bordaScores = [];

        // Inisialisasi skor 0 untuk semua alternatif
        foreach ($alternatives as $alt) {
            $bordaScores[$alt->id] = 0;
        }

        // Jumlah alternatif (n) untuk rumus poin (n - rank + 1)
        // Jika Rank 1, poin = 35. Jika Rank 35, poin = 1.
        $n = $alternatives->count();

        // 2. Loop setiap DM untuk hitung ranking TOPSIS mereka
        foreach ($dms as $dm) {
            // Hitung TOPSIS untuk DM ini
            $topsisResult = $this->topsisService->calculate($dm->id);

            // $topsisResult sudah terurut dari Rank 1 ke bawah.
            // Kita cuma perlu loop dan kasih poin.

            $currentRank = 1;
            foreach ($topsisResult as $altId => $data) {
                // Rumus Poin Borda: Poin = (Jumlah Alternatif - Ranking Sekarang) + 1
                // Contoh Rank 1: (35 - 1) + 1 = 35 Poin
                // Contoh Rank 35: (35 - 35) + 1 = 1 Poin
                $points = ($n - $currentRank) + 1;

                // Tambahkan ke total skor
                $bordaScores[$altId] += $points;

                $currentRank++;
            }
        }

        // 3. Urutkan hasil akhir berdasarkan Total Poin Terbesar
        arsort($bordaScores); // arsort mengurutkan array value dari tinggi ke rendah

        // 4. Format data untuk tampilan akhir
        $finalRanking = [];
        $rank = 1;
        foreach ($bordaScores as $altId => $score) {
            $alt = $alternatives->find($altId);
            $finalRanking[] = [
                'rank' => $rank++,
                'code' => $alt->code,
                'name' => $alt->name,
                'total_points' => $score
            ];
        }

        return $finalRanking;
    }
}