<?php

namespace App\Http\Controllers\Stats;

use App\Helpers\MetaHelper;
use App\Http\Controllers\Controller;
use App\services\Stats\ScholarshipStatService;

class ScholarshipStatsController extends Controller
{
    public function __construct(protected ScholarshipStatService $service)
    {
    }

    public function index()
    {
        return response()->json([
            'message' => 'Scholarship statistics endpoint is under construction.',
            'status' => 'coming_soon',
        ], 200);
    }

    public function scholarshipAmount()
    {
        $data = $this->service->getScholarshipAmount();

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function scholarshipPercentage()
    {
        $data = $this->service->getScholarshipPercentage();

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function scholarshipTypeDistribution()
    {
        $data = $this->service->getScholarshipTypeDistribution();

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }
}
