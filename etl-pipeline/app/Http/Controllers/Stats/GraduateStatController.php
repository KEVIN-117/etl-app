<?php

namespace App\Http\Controllers\Stats;

use App\Helpers\MetaHelper;
use App\Http\Controllers\Controller;
use App\services\Stats\GraduateStatService;
use Illuminate\Http\Request;

class GraduateStatController extends Controller
{
    public function __construct(protected GraduateStatService $graduateStatService){}
    public function index()
    {
        return response()->json([
            'message' => 'Graduate statistics endpoint is under construction.',
        ]);
    }

    public function graduatesPerYear(Request $request)
    {
        $year = $request->input('year', now()->year);

        $data = $this->graduateStatService->getGraduatesPerYear($year);

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function modalityTitle(Request $request)
    {
        $data = $this->graduateStatService->getModalityTitle();

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }
}
