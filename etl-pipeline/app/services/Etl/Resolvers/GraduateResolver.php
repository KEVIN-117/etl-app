<?php

namespace App\services\Etl\Resolvers;

use Illuminate\Support\Facades\DB;

class GraduateResolver
{
    public function resolveStudentId(int $idStudentOltp): int
    {
        return DB::table('dim_estudiantes')
            ->where('id_estudiante_oltp', $idStudentOltp)
            ->value('id');
    }

    public function resolveProgramId(int $idStudentOltp): int
    {
        return DB::table('dim_estudiantes')
            ->join('dim_programas', 'dim_estudiantes.program_id', '=', 'dim_programas.id')
            ->where('dim_estudiantes.id_estudiante_oltp', $idStudentOltp)
            ->value('id');
    }

     public function resolveTimeId(int $graduateDate): int
     {
         return DB::table('dim_tiempos')
             ->where('year', $graduateDate)
             ->value('id');
     }
}
