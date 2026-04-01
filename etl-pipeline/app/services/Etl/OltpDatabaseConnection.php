<?php

namespace App\services\Etl;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Connection;

class OltpDatabaseConnection
{
    private static ?OltpDatabaseConnection $instance = null;
    private string $sourceConnection;
    private string $targetConnection;
    private int $batchSize;
    private int $lookbackMinutes;

    private function __construct(){
        $this->sourceConnection = config('oltp.oltp_source_connection');
        $this->targetConnection = config('oltp.oltp_target_connection');
        $this->batchSize = (int) config('oltp.oltp_batch_size', 500);
        $this->lookbackMinutes = (int) config('oltp.oltp_lookback_minutes', 15);
    }

    public static function getInstance(): OltpDatabaseConnection
    {
        if (self::$instance == null){
            self::$instance = new OltpDatabaseConnection();
        }
        return self::$instance;
    }

    public function source(): Connection
    {
        return DB::connection($this->sourceConnection);
    }

    public function target(): Connection
    {
        return DB::connection($this->targetConnection);
    }
}
