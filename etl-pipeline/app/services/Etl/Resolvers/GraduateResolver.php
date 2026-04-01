<?php

namespace App\services\Etl\Resolvers;

use Illuminate\Support\Facades\DB;

class GraduateResolver
{
    use ResolvesDimensionIds;

    public function resolveStudentId(int $idStudentOltp): int
    {
        return $this->requireResolvedId(
            DB::table('dim_estudiantes')
                ->where('id_estudiante_oltp', $idStudentOltp)
                ->value('id'),
            'student_id',
            ['id_estudiante_oltp' => $idStudentOltp]
        );
    }

    public function resolveProgramId(int $idStudentOltp): int
    {
        return $this->requireResolvedId(
            DB::table('dim_estudiantes')
                ->join('dim_programas', 'dim_estudiantes.program_id', '=', 'dim_programas.id')
                ->where('dim_estudiantes.id_estudiante_oltp', $idStudentOltp)
                ->value('dim_programas.id'),
            'program_id',
            ['id_estudiante_oltp' => $idStudentOltp]
        );
    }

     public function resolveTimeId(int $graduateDate): int
     {
         return $this->requireResolvedId(
             DB::table('dim_tiempos')
                 ->where('year', $graduateDate)
                 ->value('id'),
             'time_id',
             ['year' => $graduateDate]
         );
     }
}
