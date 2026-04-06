<?php

namespace App\Http\Controllers\Stats;

use App\Http\Controllers\Controller;

class GenderController extends Controller
{
    public function index()
    {
        return response()->json([
            'message' => 'Faculty statistics endpoint is under construction.',
            'status' => 'coming_soon',
        ], 200);
    }
}
