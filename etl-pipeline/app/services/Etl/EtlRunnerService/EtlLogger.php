<?php

namespace App\services\Etl\EtlRunnerService;

class EtlLogger
{
    public function log(string $message): void
    {
        // Aquí podrías implementar una lógica más avanzada, como escribir en un archivo o en una base de datos
        echo "[" . date('Y-m-d H:i:s') . "] " . $message . PHP_EOL;
    }
}
