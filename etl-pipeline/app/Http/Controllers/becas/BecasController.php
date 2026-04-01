<?php

namespace App\Http\Controllers\becas;

use App\Http\Controllers\Controller;
use App\services\BecasService;

class BecasController extends Controller
{
    public function __construct(private BecasService $becasService){}

    public function index()
    {
        return response()->json($this->becasService->index());
    }
}
