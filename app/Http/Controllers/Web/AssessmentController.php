<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Alternatif;
use App\Models\Assesment;
use App\Models\Kriteria;
use App\Models\User;

class AssessmentController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('assessments.index', compact('users'));
    }

    public function listResto($userId)
    {
        $alternatives = Alternatif::all();
        $user = User::findOrFail($userId);

        return view('assessments.list-resto', compact('user', 'alternatives'));
    }

    public function edit($userId, $alternativeId)
    {

        $user = User::findOrFail($userId);
        $alternative = Alternatif::findOrFail($alternativeId);
        $criteria = Kriteria::all();

        $currentAssessments = Assesment::where('user_id', $userId)
            ->where('alternative_id', $alternativeId)
            ->pluck('value', 'criterion_id')
            ->toArray();

        return view('assessments.form', compact('user', 'alternative', 'criteria', 'currentAssessments'));
    }

    public function update(Request $request, $userId, $alternativeId)
    {

        foreach ($request->scores as $criterionId => $value) {
            Assesment::updateOrCreate(
                [
                    'user_id' => $userId,
                    'alternative_id' => $alternativeId,
                    'criterion_id' => $criterionId,
                ],
                [
                    'value' => $value,
                ]
            );
        }

        return redirect()->route('assessments.list', $userId)
            ->with('success', 'Penilaian berhasil disimpan!');
    }
}