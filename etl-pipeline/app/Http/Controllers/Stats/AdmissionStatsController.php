<?php

namespace App\Http\Controllers\Stats;

use App\Helpers\MetaHelper;
use App\Http\Controllers\Controller;
use App\services\Stats\AdmissionStatService;

class AdmissionStatsController extends Controller
{
    public function __construct(protected AdmissionStatService $service){}

    public function index()
    {
        return response()->json([
            'message' => 'Admission statistics endpoint is under construction.',
            'status' => 'coming_soon',
        ], 200);
    }

    public function admissionsByYear()
    {
        $data = $this->service->getAmountOfAdmissionsPerYear();

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function admissionsByFaculty()
    {
        $data = $this->service->getAdmissionsByFaculty();

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function admissionsByCareer()
    {
        $data = $this->service->getAdmissionsByCareer();

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function admissionScoreAverage()
    {
        $data = $this->service->getAdmissionScoreAverage();

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function admissionScoreDistribution()
    {
        $data = $this->service->getAdmissionScoreDistribution();

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }
}
