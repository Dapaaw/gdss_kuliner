<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\TopsisServices;
use App\Services\BordaService;

class GdssController extends Controller
{
    protected $bordaService;
    protected $topsisService;

    public function __construct(BordaService $bordaService, TopsisServices $topsisService)
    {
        $this->bordaService = $bordaService;
        $this->topsisService = $topsisService;
    }

    public function checkTopsis($userId)
    {
        try {
            $result = $this->topsisService->calculate($userId);
            return response()->json([
                'status' => 'success',
                'dm_user_id' => (string)$userId,
                'total_data' => count($result),
                'data' => $result
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function checkBorda()
    {
        try {
            $result = $this->bordaService->calculateGroupRanking();
            $resultValues = array_values($result);
            return response()->json([
                'status' => 'success',
                'message' => 'Penghitungan GDSS dengan metode Borda berhasil.', 
                'top_rank' => $resultValues[0] ?? null,
                'all_rankings' => $resultValues
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage(),
                'line' => $e->getLine(),
                'file' => $e->getFile()
            ], 500);
        }
    }
}