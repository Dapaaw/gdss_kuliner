<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\Assesment;
use App\Models\Kriteria;
use App\Models\User;

class TopsisServices
{
    /**
     * Hitung TOPSIS untuk satu User (DM) spesifik.
     */
    public function calculate($userId)
    {
        $alternatives = Alternatif::all();
        $criteria = Kriteria::all();

        $assessments = Assesment::where('user_id', $userId)->get();

        $user = User::find($userId);
        $weights = $user ? $user->dmWeights->pluck('weight', 'criterion_id')->toArray() : [];

        $divisors = [];
        foreach ($criteria as $c) {
            $sumSquared = $assessments->where('criterion_id', $c->id)->sum(function ($item) {
                return pow($item->value, 2);
            });
            $divisors[$c->id] = sqrt($sumSquared);
        }

        $normalizedMatrix = []; // Ini matriks R
        foreach ($alternatives as $alt) {
            foreach ($criteria as $c) {
                $val = $assessments->where('alternative_id', $alt->id)
                    ->where('criterion_id', $c->id)
                    ->first()?->value ?? 0;

                $divisor = $divisors[$c->id] == 0 ? 1 : $divisors[$c->id];

                $normalizedMatrix[$alt->id][$c->id] = $val / $divisor;
            }
        }

        $weightedMatrix = [];
        foreach ($alternatives as $alt) {
            foreach ($criteria as $c) {
                $weight = $weights[$c->id] ?? 0;
                $r_val = $normalizedMatrix[$alt->id][$c->id] ?? 0;

                $weightedMatrix[$alt->id][$c->id] = $r_val * $weight;
            }
        }


        $idealPositive = []; // A+
        $idealNegative = []; // A-

        foreach ($criteria as $c) {
            $columnValues = array_column($weightedMatrix, $c->id);

            if ($c->type == 'benefit') {
                $idealPositive[$c->id] = max($columnValues);
                $idealNegative[$c->id] = min($columnValues);
            } else {
                $idealPositive[$c->id] = min($columnValues);
                $idealNegative[$c->id] = max($columnValues);
            }
        }

        $distances = [];
        foreach ($alternatives as $alt) {
            $sumPos = 0;
            $sumNeg = 0;

            foreach ($criteria as $c) {
                $y_val = $weightedMatrix[$alt->id][$c->id] ?? 0;

                $sumPos += pow($y_val - $idealPositive[$c->id], 2);
                $sumNeg += pow($y_val - $idealNegative[$c->id], 2);
            }

            $dPlus = sqrt($sumPos);
            $dMinus = sqrt($sumNeg);

            if ($dMinus + $dPlus == 0) {
                $preference = 0;
            } else {
                $preference = $dMinus / ($dMinus + $dPlus);
            }

            $distances[$alt->id] = [
                'alternative_name' => $alt->name,
                'alternative_code' => $alt->code,
                'd_plus' => $dPlus,
                'd_minus' => $dMinus,
                'preference' => $preference
            ];
        }

        uasort($distances, function ($a, $b) {
            return $b['preference'] <=> $a['preference'];
        });

        return $distances;
    }
}