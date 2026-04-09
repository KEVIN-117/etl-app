<?php

namespace App\services\Etl\Resolvers;

use Illuminate\Support\Facades\DB;

class ProgramResolver
{
    use ResolvesDimensionIds;

    public function resolveProgramId(int $idOltpFacultyId): int
    {
        return $this->requireResolvedId(
            DB::table('dim_facultads')
                ->where($this->facultyOltpColumn(), $idOltpFacultyId)
                ->value('id'),
            'faculty_id',
            ['id_facultad_oltp' => $idOltpFacultyId]
        );
    }
}
