<?php

namespace App\services\Stats;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AdmissionStatService
{
    public function countAdmissionsByYear(int $year): Collection
    {
        return DB::table('fact_admisiones as a')
            ->join('dim_tiempos as t', 'a.time_id', '=', 't.id')
            ->where('t.year', $year)
            ->select(DB::raw('COUNT(*) as total_admissions'))
            ->get();
    }
    public function getAmountOfAdmissionsPerYear(): Collection
    {
        return DB::table('fact_admisiones as a')
            ->join('dim_tiempos as dt', 'dt.id', '=', 'a.time_id')
            ->groupBy('dt.year')
            ->orderBy('dt.year')
            ->select('dt.year', DB::raw('COUNT(*) as total_admissions'))
            ->get();
    }

    /*
     SELECT
            df.name,
            count(*) as cantidad_admisiones
     FROM fact_admisiones as a
     join dim_estudiantes e on a.student_id = e.id
     join dim_programas p on e.program_id = p.id
     join dim_facultads as df on p.faculty_id = df.id
     group by df.name
     order by cantidad_admisiones desc;
     */
    public function getAdmissionsByFaculty(): Collection
    {
        return DB::table('fact_admisiones as a')
            ->join('dim_estudiantes as e', 'a.student_id', '=', 'e.id')
            ->join('dim_programas as p', 'e.program_id', '=', 'p.id')
            ->join('dim_facultads as df', 'p.faculty_id', '=', 'df.id')
            ->groupBy('df.name')
            ->orderBy('total_admissions', 'desc')
            ->select('df.name as faculty_name', DB::raw('COUNT(*) as total_admissions'))
            ->get();
    }

    public function getAdmissionsByCareer(): Collection
    {
        return DB::table('fact_admisiones as a')
            ->join('dim_programas as dp', 'dp.id', '=', 'a.program_id')
            ->groupBy('dp.name')
            ->orderBy('total_admissions', 'desc')
            ->select('dp.name as career_name', DB::raw('COUNT(*) as total_admissions'))
            ->get();
    }

    public function getAdmissionScoreAverage(): Collection
    {
        return DB::table('fact_admisiones as a')
            ->join('dim_tiempos as dt', 'dt.id', '=', 'a.time_id')
            ->groupBy('dt.year')
            ->orderBy('dt.year')
            ->select('dt.year', DB::raw('AVG(a.score) as average_score'))
            ->get();
    }

    // SCORE DISTRIBUTION: histogram (ej: 0-50, 50-70, 70-100)
    public function getAdmissionScoreDistribution(): Collection {
        return DB::table('fact_admisiones as a')
            ->select(DB::raw("
            CASE
                WHEN a.score < 50 THEN '0-50'
                WHEN a.score >= 50 AND a.score < 70 THEN '50-70'
                WHEN a.score >= 70 AND a.score < 90 THEN '70-90'
                ELSE '90-100'
            END AS score_range
        "), DB::raw('COUNT(*) as total'))
            ->groupBy('score_range')
            ->orderBy('score_range')
            ->get();
    }
}
