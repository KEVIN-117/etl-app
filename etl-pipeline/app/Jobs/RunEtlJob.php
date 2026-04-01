<?php

namespace App\Jobs;

use App\services\Etl\EtlRunnerService\Runner;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class RunEtlJob implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new job instance.
     */
    public function __construct(protected string $option, protected ?string $endDateTime = null)
    {
        //
    }

    /**
     * Execute the job.
     */
    public function handle(Runner $runner): void
    {
        //
        $runner->run($this->option, $this->endDateTime);
    }
}
