<?php

namespace App\services\Etl;

use App\services\Etl\EtlRunnerService\Runner;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use function Laravel\Prompts\select;

class EtlService
{
    protected Runner $runner;
    public function __construct(Runner $runner){
        $this->runner = $runner;
    }

    /**
     * @throws \Exception
     */
    public function runEtl(string $type, $endDate): array
    {
        return $this->runner->run($type, $endDate);
    }

    public function getHistory(): Collection
    {
        return DB::table('etl_process_requests as epr')
            ->select('epr.request_id', 'epr.option', 'epr.end_date_time', 'epr.status', 'epr.message', 'epr.result', 'epr.error', 'epr.started_at', 'epr.finished_at', DB::raw('epr.finished_at - epr.started_at as duration'))
            ->orderByDesc('created_at')
            ->get();
    }
}
