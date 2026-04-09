<?php

namespace App\services\Stats;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ScholarshipStatService
{
    public function getScholarshipAmount(): Collection
    {
        return DB::table('fact_becas as b')
            ->select(DB::raw('COUNT(*) as total'))
            ->get();
    }
    // student percentage with scholarship -> becados / total estudiantes
    public function getScholarshipPercentage(): float
    {
        $totalStudents = DB::table('dim_estudiantes')->count();
        $totalScholarships = DB::table('fact_becas')->count();

        if ($totalStudents === 0) {
            return 0.0; // Avoid division by zero
        }

        return ($totalScholarships / $totalStudents) * 100;
    }

    // type scholarship distribution
    public function getScholarshipTypeDistribution(): Collection
    {
        return DB::table('fact_becas as b')
            ->join('dim_tipos as dt', 'b.type_id', '=', 'dt.id')
            ->groupBy('dt.name')
            ->orderBy('total', 'desc')
            ->select('dt.name as type', DB::raw('COUNT(*) as total'))
            ->get();
    }
}
