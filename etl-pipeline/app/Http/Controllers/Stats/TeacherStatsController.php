<?php

namespace App\Http\Controllers\Stats;

use App\Http\Controllers\Controller;
use App\services\Stats\TeacherStatService;

class TeacherStatsController extends Controller
{
    public function __construct(protected TeacherStatService $service)
    {
    }

    public function index()
    {
        return response()->json([
            'message' => 'Teacher statistics endpoint is under construction.',
            'status' => 'coming_soon',
        ], 200);
    }
}
