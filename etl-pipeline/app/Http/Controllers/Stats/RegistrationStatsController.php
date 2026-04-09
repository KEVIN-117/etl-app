<?php

namespace App\Http\Controllers\Stats;

use App\Helpers\MetaHelper;
use App\Http\Controllers\Controller;
use App\services\Stats\RegistrationStatService;
use Illuminate\Http\Request;

class RegistrationStatsController extends Controller
{
    public function __construct(protected RegistrationStatService $service)
    {
    }

    public function index()
    {
        return response()->json([
            'message' => 'Registration statistics endpoint is under construction.',
            'status' => 'coming_soon',
        ], 200);
    }

    public function registrationsByYear(Request $request)
    {
        $year = $request->input('year');
        $data = $this->service->getRegistrationPerYearStats($year ? (int) $year : null);

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function registrationsByFaculty()
    {
        $data = $this->service->registrationsPerFacultyStats();

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function registrationsByCareer()
    {
        $data = $this->service->registrationsPerCareerStats();

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }

    public function registrationsByEnrollmentType()
    {
        $data = $this->service->registrationsPerTypeEnrollmentStats();

        return response()->json([
            'data' => $data,
            'meta' => MetaHelper::build(),
        ]);
    }
}
