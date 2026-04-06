<?php

namespace App\services\Stats;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class StudentStatService
{
    public function countStudentsByGestion(int $year): int
    {
        return DB::table('fact_matriculas as f')
            ->join('dim_tiempos as t', 'f.time_id', '=', 't.id')
            ->where('t.year', $year)
            ->count();
    }

    public function countByFaculty(int $year): Collection
    {
        return DB::table('fact_matriculas as f')
            ->join('dim_tiempos as t', 'f.time_id', '=', 't.id')
            ->join('dim_facultads as fac', 'f.faculty_id', '=', 'fac.id')
            ->where('t.year', $year)
            ->select('fac.name', DB::raw('COUNT(*) as total'))
            ->groupBy('fac.name')
            ->get();
    }

    public function countByGender(int $year): Collection
    {
        return DB::table('fact_matriculas as f')
            ->join('dim_tiempos as t', 'f.time_id', '=', 't.id')
            ->join('dim_estudiantes as e', 'f.student_id', '=', 'e.id')
            ->where('t.year', $year)
            ->select('e.gender', DB::raw('COUNT(*) as total'))
            ->groupBy('e.gender')
            ->get();
    }

    public function countByCareer(int $year): Collection
    {
        return DB::table('fact_matriculas as f')
            ->join('dim_tiempos as t', 'f.time_id', '=', 't.id')
            ->join('dim_programas as c', 'f.program_id', '=', 'c.id')
            ->where('t.year', $year)
            ->select('c.name', DB::raw('COUNT(*) as total'))
            ->groupBy('c.name')
            ->get();
    }

    // Year-on-year growth
    public function yearOnYearGrowth(int $year): Collection
    {
        return DB::table('fact_matriculas as f')
            ->join('dim_tiempos as t', 'f.time_id', '=', 't.id')
            ->whereIn('t.year', [$year, $year - 1])
            ->select('t.year', DB::raw('COUNT(*) as total'))
            ->groupBy('t.year')
            ->get();
    }

    // Active vs. inactive students
    /*public function activeVsInactive(int $year): Collection
    {
        return DB::table('fact_matriculas as f')
            ->join('dim_tiempos as t', 'f.time_id', '=', 't.id')
            ->where('t.year', $year)
            ->select(DB::raw('CASE WHEN f.active = 1 THEN "Active" ELSE "Inactive" END as status'), DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->get();
    }*/

    // Age Distribution
    public function ageDistribution(): Collection
    {
        return DB::table('dim_estudiantes as e')
            ->select(DB::raw('EXTRACT(YEAR FROM AGE(CURRENT_DATE, e.birth_date)) AS age'), DB::raw('count(*) as total'))
            ->groupBy('age')
            ->orderBy('age')
            ->get();
    }

}
