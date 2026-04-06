<?php

namespace App\services\Stats;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RegistrationStatService
{
    // REGISTRATIONS PER YEAR
    public function getRegistrationPerYearStats(int $year = null): Collection
    {
        $query = DB::table('fact_matriculas as fm')
            ->join('dim_tiempos as td', 'td.id', '=', 'fm.time_id')
            ->groupBy('td.year')
            ->orderBy('td.year', 'asc')
            ->select('td.year', DB::raw('COUNT(*) as total_registrations'));

        if ($year !== null) {
            $query->where('td.year', '=', $year);
        }

        return $query->get();
    }

    // REGISTRATIONS PER FACULTY
    public function registrationsPerFacultyStats(): Collection
    {
        return DB::table('fact_matriculas as fm')
            ->join('dim_facultads as df', 'df.id', '=', 'fm.faculty_id')
            ->groupBy('df.name')
            ->orderBy('total_registrations', 'desc')
            ->select('df.name as faculty_name', DB::raw('COUNT(*) as total_registrations'))
            ->get();
    }

    // REGISTRATIONS PER CAREER (PROGRAM)
    public function registrationsPerCareerStats(): Collection
    {
        return DB::table('fact_matriculas as fm')
            ->join('dim_programas as dp', 'dp.id', '=', 'fm.program_id')
            ->groupBy('dp.name')
            ->orderBy('total_registrations', 'desc')
            ->select('dp.name as career_name', DB::raw('COUNT(*) as total_registrations'))
            ->get();
    }

    // REGISTRATIONS PER TYPE
    public function registrationsPerTypeEnrollmentStats(): Collection
    {
        return DB::table('fact_matriculas as fm')
            ->join('dim_tipos as dt', 'dt.id', '=', 'fm.type_id')
            ->groupBy('dt.name')
            ->orderBy('dt.name', 'asc')
            ->select('dt.name', DB::raw('COUNT(*) as total'))
            ->get();
    }

}
