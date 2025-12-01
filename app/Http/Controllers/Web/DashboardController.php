<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Services\TopsisServices;
use App\Services\BordaService;
use App\Models\User;

class DashboardController extends Controller
{
    protected $bordaService;
    protected $topsisService;

    public function __construct(BordaService $bordaService, TopsisServices $topsisService)
    {
        $this->bordaService = $bordaService;
        $this->topsisService = $topsisService;
    }

    public function index()
    {
        $rankings = $this->bordaService->calculateGroupRanking();


        return view('dashboard', [
            'rankings' => $rankings,
            'top_resto' => $rankings[0] ?? null,
        ]);
    }

    public function topsisDetail($userId)
    {
        $topsisData = $this->topsisService->calculate($userId);
        $user = User::find($userId);

        return view('detail-topsis', [
            'user' => $user,
            'results' => $topsisData,
        ]);
    }
}
