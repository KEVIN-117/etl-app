<?php

namespace App\Http\Controllers;

use App\Jobs\RunEtlJob;
use App\services\Etl\EtlService;
use Illuminate\Http\Request;

class EtlController extends Controller
{
    public function __construct(private EtlService $etlService)
    {

    }
    public function loadDataset(Request $request)
    {
        RunEtlJob::dispatch(
            $request->input('option', 'incremental'),
            $request->input('endDateTime')
        );

        return response()->json([
            'message' => 'ETL enviado a procesamiento en segundo plano'
        ]);
    }
}
