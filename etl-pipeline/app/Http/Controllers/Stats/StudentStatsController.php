<?php

namespace App\Http\Controllers\Stats;

use App\Helpers\MetaHelper;
use App\Http\Controllers\Controller;
use App\services\Stats\StudentStatService;
use Illuminate\Http\Request;

class StudentStatsController extends Controller
{
    public function __construct(protected StudentStatService $service)
    {
    }
    public function studentsByGestion(Request $request)
    {
        $year = $request->input('year', now()->year);

        $data = $this->service->countStudentsByGestion($year);

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function studentsByFaculty(Request $request)
    {
        $year = $request->input('year', now()->year);

        $data = $this->service->countByFaculty($year);

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function studentsByGender(Request $request)
    {
        $year = $request->input('year', now()->year);

        $data = $this->service->countByGender($year);

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function studentsByYear(Request $request){
        $year = $request->input('year', now()->year);

        $data = $this->service->countByCareer($year);
        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function yearOnYearGrowth(Request $request)
    {
        $year = $request->input('year', now()->year);
        $data = $this->service->yearOnYearGrowth($year);
        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function ageDistribution(Request $request)
    {
        $data = $this->service->ageDistribution();
        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }
}
