<?php

namespace App\services\Etl\Resolvers;

use Illuminate\Support\Facades\DB;

class FacultyResolver
{
        public function resolveFacultyId(int $idOltpFacultyId): int
        {
            return DB::table('dim_facultads')
                ->where('id_facultad_oltp', $idOltpFacultyId)
                ->value('id');
        }
}
