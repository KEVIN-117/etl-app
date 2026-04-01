<?php

namespace App\services\Etl\Resolvers;

use Illuminate\Support\Facades\DB;

class EnrollmentResolver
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

    public function resolveFacultyId(int $idStudentOltp): int
    {
        return DB::table('dim_estudiantes')
            ->join('dim_programas', 'dim_estudiantes.program_id', '=', 'dim_programas.id')
            ->join('dim_facultads', 'dim_programas.faculty_id', '=', 'dim_facultads.id')
            ->where('dim_estudiantes.id_estudiante_oltp', $idStudentOltp)
            ->value('id');
    }

    public function resolveTypeId(int $typeName): int
    {
        return DB::table('dim_tipos')->select('id')
            ->where('name', $typeName)
            ->value('id');
    }
}
