<?php

namespace App\services\Etl\Resolvers;

use Illuminate\Support\Facades\DB;

class ProgramResolver
{
    // $table->foreignId('faculty_id')->constrained('dim_facultads');
    public function resolveProgramId(int $idOltpFacultyId){
        return DB::table('dim_facultads')
            ->where('dim_facultads.id_facultad_oltp ', $idOltpFacultyId)
            ->value('id');
    }
}
