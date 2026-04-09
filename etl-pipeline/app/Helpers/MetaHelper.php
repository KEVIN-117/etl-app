<?php

namespace App\Helpers;

use Illuminate\Support\Facades\DB;

class MetaHelper
{
    public static function build(): array
    {
        $lastRun = DB::table('etl_runs')
            ->where('status', 'success')
            ->orderByDesc('finished_at')
            ->first();

        if ($lastRun) {
            return [
                'as_of' => $lastRun->finished_at,
                'freshness_seconds' => now()->diffInSeconds($lastRun->finished_at),
                'source' => 'etl_replica',
            ];
        }

        return [
            'as_of' => null,
            'freshness_seconds' => null,
            'source' => 'etl_replica',
        ];
    }

}
