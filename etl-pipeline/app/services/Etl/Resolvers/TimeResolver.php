<?php

namespace App\services\Etl\Resolvers;

use Illuminate\Support\Facades\DB;

class TimeResolver
{
    public function resolveTimeIdFromGestion(int $gestion): int
    {
        $date = $gestion . '-01-01';

        return DB::table('dim_tiempos')
            ->where('date', $date)
            ->value('id');
    }

     public function resolveTimeIdFromDate(string $date): int
     {
         $id = DB::table('dim_tiempos')
             ->where('date', $date)
             ->value('id');

         if (!$id) {
             $id = DB::table('dim_tiempos')->insertGetId([
                 'date'       => $date,
                 'year'       => date('Y', strtotime($date)),
                 'month'      => date('n', strtotime($date)),
                 'day'        => date('j', strtotime($date)),
                 'week'       => date('W', strtotime($date)),
                 'quarter'    => ceil(date('n', strtotime($date)) / 3),
                 'day_of_week'=> date('l', strtotime($date)),
                 'month_name' => date('F', strtotime($date)),
                 'created_at' => now(),
                 'updated_at' => now(),
             ]);

         }
         return (int)$id;
     }
}
