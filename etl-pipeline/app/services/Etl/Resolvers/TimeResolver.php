<?php

namespace App\services\Etl\Resolvers;

use Illuminate\Support\Facades\DB;

class TimeResolver
{
    use ResolvesDimensionIds;

    public function resolveTimeIdFromGestion(int $gestion): int
    {
        $date = $gestion . '-01-01';

        return $this->resolveTimeIdFromDate($date);
    }

    public function resolveTimeIdFromDate(string $date): int
    {
         $normalizedDate = date('Y-m-d', strtotime($date));

         DB::table('dim_tiempos')->updateOrInsert(
             ['date' => $normalizedDate],
             [
                 'year' => (int) date('Y', strtotime($normalizedDate)),
                 'month' => (int) date('n', strtotime($normalizedDate)),
                 'day' => (int) date('j', strtotime($normalizedDate)),
                 'week' => (int) date('W', strtotime($normalizedDate)),
                 'quarter' => (int) ceil(date('n', strtotime($normalizedDate)) / 3),
                 'day_of_week' => date('l', strtotime($normalizedDate)),
                 'month_name' => date('F', strtotime($normalizedDate)),
                 'updated_at' => now(),
             ]
         );

         return $this->requireResolvedId(
             DB::table('dim_tiempos')
                 ->where('date', $normalizedDate)
                 ->value('id'),
             'time_id',
             ['date' => $normalizedDate]
         );
     }
}
