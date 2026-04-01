<?php

namespace App\services\Etl;

use App\services\Etl\EtlRunnerService\Runner;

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
}
