<?php

namespace App\services\Etl\EtlRunnerService;

use Illuminate\Support\Facades\Log;

class EtlLogger
{
    public function info(string $message, array $context = []): void
    {
        Log::channel('etl')->info($message, $context);
    }

    public function warning(string $message, array $context = []): void
    {
        Log::channel('etl')->warning($message, $context);
    }

    public function error(string $message, array $context = []): void
    {
        Log::channel('etl')->error($message, $context);
    }
}
