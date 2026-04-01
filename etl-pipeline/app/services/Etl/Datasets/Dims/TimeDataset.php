<?php

namespace App\services\Etl\Datasets\Dims;

use App\services\Etl\OltpDatabaseConnection;
use Illuminate\Support\Facades\DB;

class TimeDataset
{
    private function transform(array $record): array
    {
        return [
            'date' => $record['date'],
            'year' => $record['year'],
            'month' => $record['month'],
            'day' => $record['day'],
            'week' => $record['week'],
            'quarter' => $record['quarter'],
            'day_of_week' => $record['day_of_week'],
            'month_name' => $record['month_name'],
        ];
    }

    public function run(): void
    {
        $db = OltpDatabaseConnection::getInstance();

        $time = $db::getInstance()->source()->select("
            SELECT
                d::date as date,
                EXTRACT(YEAR FROM d) as year,
                EXTRACT(MONTH FROM d) as month,
                EXTRACT(DAY FROM d) as day,
                EXTRACT(WEEK FROM d) as week,
                EXTRACT(QUARTER FROM d) as quarter,
                TO_CHAR(d, 'Day') AS day_of_week,
                TO_CHAR(d, 'Month') AS month_name,
                NOW() as created_at,
                NOW() as updated_at
            FROM generate_series(
                         '2015-01-01'::date,
                         '2035-12-31'::date,
                         '1 day'
                 ) AS d;
        ");
        foreach ($time as $record) {
            $row = $this->transform((array) $record);
            DB::table('dim_tiempos')->updateOrInsert(
                ['date' => $row['date']],
                $row
            );
        }
    }
}
