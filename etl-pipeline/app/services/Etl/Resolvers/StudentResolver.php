<?php

namespace App\services\Etl\Resolvers;

use Illuminate\Support\Facades\DB;

class StudentResolver
{
    use ResolvesDimensionIds;

    public function resolveProgramId(int $programId): int
    {
        return $this->requireResolvedId(
            DB::table('dim_programas')
                ->where('id_programa_oltp', $programId)
                ->value('id'),
            'program_id',
            ['id_programa_oltp' => $programId]
        );
    }
}
