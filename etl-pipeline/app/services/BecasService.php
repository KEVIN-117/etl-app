<?php

namespace App\services;

use App\services\Etl\OltpDatabaseConnection;
use Illuminate\Support\Facades\DB;

class BecasService
{
    public function index()
    {
        $db = OltpDatabaseConnection::getInstance();

        $batchSize = (int) config('oltp.oltp_batch_size', 500);
        $lookbackMinutes = (int) config('oltp.oltp_lookback_minutes', 15);
        $startedAt = now();
        $rowsProcessed = 0;
        $maxWatermark = null;

        try {
            $query = $db->source()->table('becas')->paginate(100);

            /*
             * id BIGSERIAL PRIMARY KEY,
                       id_estudiante BIGINT REFERENCES estudiantes(id),
                       tipo_beca VARCHAR(100),
                       porcentaje NUMERIC(5,2),
                       gestion INT,
                       estado VARCHAR(50),
                       created_at TIMESTAMP,
                       updated_at TIMESTAMP
             */
            return [
                'data' => $query->items(),
                'meta' => [
                    'total' => $query->total(),
                    'current_page' => $query->currentPage(),
                    'last_page' => $query->lastPage(),
                    'per_page' => $query->perPage(),
                    'next_page_url' => $query->nextPageUrl(),
                    'prev_page_url' => $query->previousPageUrl(),
                    'from' => $query->firstItem(),
                    'to' => $query->lastItem(),
                    'started_at' => $startedAt,
                    'rows_processed' => $rowsProcessed,
                    'max_watermark' => $maxWatermark,
                ],
            ];
        }catch (\Exception $e) {
            // Log the error
            return response()->json([
                'error' => 'Failed to fetch becas data',
                'message' => $e->getMessage(),
            ], 500);
        }
    }
}
