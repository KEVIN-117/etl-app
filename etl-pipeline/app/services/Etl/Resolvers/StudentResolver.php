<?php

namespace App\services\Etl\Resolvers;

use Illuminate\Support\Facades\DB;

class StudentResolver
{
    public function resolveProgramId(int $programId): int
    {
        return DB::table('dim_programas')
            ->where('id_programa_oltp', $programId)
            ->value('id');
    }
}
