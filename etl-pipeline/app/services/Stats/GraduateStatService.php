<?php

namespace App\services\Stats;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class GraduateStatService
{
    public function getGraduatesPerYear(int $year): int
    {
        return DB::table('fact_graduados as g')
            ->join('dim_tiempos as t', 'g.time_id', '=', 't.id')
            ->where('t.year', $year)
            ->count();
    }

    public function getModalityTitle(): Collection
    {
        return DB::table('fact_graduados as g')
            ->join('dim_tipos as m', 'g.modality', '=', 'm.name')
            ->groupBy('m.name')
            ->orderBy('total_graduates', 'desc')
            ->select('m.name as modality_name', DB::raw('COUNT(*) as total_graduates'))
            ->get();
    }
}
