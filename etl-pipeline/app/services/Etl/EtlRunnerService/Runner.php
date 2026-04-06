<?php

namespace App\services\Etl\EtlRunnerService;

use App\services\Etl\OltpDatabaseConnection;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class Runner
{
    private OltpDatabaseConnection $oltpConnection;
    public function __construct(protected DatasetRegistry $registry)
    {
        $this->oltpConnection = OltpDatabaseConnection::getInstance();
    }

    public function run(string $options, $endDateTime): array
    {
        $this->runDimensions();
        $responses = [];
        foreach ($this->registry->datasets() as $name => $dataset) {
            $definition = $dataset->definition();

            $sourceTable = $definition['source_table'];
            $targetTable = $definition['target_table'];
            $uniqueBy = $definition['unique_by'];
            $jobName = $definition['job_name'];


            if (empty($uniqueBy) || empty($uniqueBy[0])) {
                throw new \Exception("unique_by no definido para {$jobName}");
            }
            $runId = DB::table('etl_runs')->insertGetId([
                'job_name' => $jobName,
                'status' => 'running',
                'started_at' => now(),
            ]);
            $responses[$name] = match ($options) {
                'full' => $this->runDataset($name, $dataset, $sourceTable, $targetTable, $uniqueBy, $runId),
                'incremental' => $this->runDatasetIncremental($name, $dataset, $sourceTable, $targetTable, $uniqueBy, $jobName, $runId),
                'range_date' => $this->runDatasetInRangeDate($name, $dataset, $endDateTime, $sourceTable, $targetTable, $uniqueBy, $jobName, $runId),
                default => throw new \InvalidArgumentException("Invalid option: {$options}"),
            };
            // Log the completion of the job
            Log::info("Completed ETL job for dataset: {$name}");
        }

        $hasFailures = collect($responses)->contains(fn (array $response) => ($response['status'] ?? null) === 'failed');

        return [
            'status' => $hasFailures ? 'failed' : 'success',
            'message' => $hasFailures
                ? 'ETL finished with dataset failures.'
                : 'ETL finished successfully.',
            'mode' => $options,
            'datasets' => $responses,
            'error' => $hasFailures ? 'One or more datasets failed during ETL execution.' : null,
        ];
    }

    private function runDataset(string $name, $dataset, $sourceTable, $targetTable, $uniqueBy, int $runId): array
    {
        try {
            Log::info("Starting ETL job for dataset: {$name}");

            $this->oltpConnection->source()
                ->table($sourceTable)
                ->orderBy('id')
                ->chunk(1000, function ($chunk) use ($targetTable, $uniqueBy, $dataset) {
                    $batch = [];
                    foreach ($chunk as $row) {
                        Log::info("Transforming record ID: {$row->id} for dataset: {$dataset->definition()['job_name']}");
                        Log::info("Record data: " . json_encode($row));
                        $transformed = $dataset->transform((array)$row);
                        $batch[] = $transformed;

                        // 🔹 insertar por lotes (cada 1000)
                        if (count($batch) >= 1000) {
                            Log::info("Processing batch of 1000 records for dataset: {$dataset->definition()['job_name']}");
                            $this->upsert($targetTable, $batch, $uniqueBy);
                            $batch = [];
                        }
                    }
                    // 🔹 insertar lo restante
                    if (!empty($batch)) {
                        $this->upsert($targetTable, $batch, $uniqueBy);
                    }
                });
            DB::table('etl_runs')
                ->where('id', $runId)
                ->update([
                    'status' => 'success',
                    'finished_at' => now(),
                ]);
            return [
                'status' => 'success',
                'run_id' => $runId,
                'message' => "Successfully running ETL job for dataset: {$name}",
                'error' => null,
            ];
        }catch (\Exception $e) {
            DB::table('etl_runs')
                ->where('id', $runId)
                ->update([
                    'status' => 'failed',
                    'errors' => $e->getMessage(),
                    'finished_at' => now(),
                ]);
            Log::error("Error processing dataset {$name}: " . $e->getMessage());
            return [
                'status' => 'failed',
                'run_id' => $runId,
                'message' => "Error processing dataset {$name}: ",
                'error' => $e->getMessage(),
            ];
        }
    }

    private function upsert(string $table, array $rows, array $uniqueBy): void
    {
        foreach ($rows as $row) {
            $attributes = [];
            foreach ($uniqueBy as $column) {
                $attributes[$column] = $row[$column];
            }

            DB::table($table)->updateOrInsert($attributes, $row);
        }
    }

    private function runDimensions(): void
    {
        foreach ($this->registry->dims() as $name => $dim) {
            $dim->run();
        }
    }

    private function getLastWatermark(string $jobName): ?string
    {
        return DB::table('etl_runs')
            ->where('job_name', $jobName)
            ->where('status', 'success')
            ->orderByDesc('finished_at')
            ->value('last_watermark');
    }

    private function runDatasetIncremental(string $name, $dataset, $sourceTable, $targetTable, $uniqueBy, $jobName, int $runId): array
    {
        try {
            $watermark = $this->getLastWatermark($jobName);
            $maxWatermark = $watermark;

            $query = $this->oltpConnection->source()
                ->table($sourceTable);

            if ($watermark) {
                // $query->where('updated_at', '>', $watermark);
                $query->where(function ($q) use ($watermark) {
                    $q->where('updated_at', '>', $watermark)
                        ->orWhere('updated_at', '=', $watermark);
                });
            }

            $maxWatermark = $this->runEtl($query, $dataset, $targetTable, $uniqueBy, $maxWatermark, $runId);
            Log::info("Completed incremental ETL job for dataset: {$name}, new watermark: {$maxWatermark}");
            return [
                'status' => 'success',
                'run_id' => $runId,
                'message' => "Successfully running ETL job for dataset: {$name}",
                'error' => null,
            ];
        }catch (\Exception $e) {
            DB::table('etl_runs')
                ->where('id', $runId)
                ->update([
                    'status' => 'failed',
                    'errors' => $e->getMessage(),
                    'finished_at' => now(),
                ]);
            Log::info("Error processing dataset {$name}: " . $e->getMessage());
            return [
                'status' => 'failed',
                'run_id' => $runId,
                'message' => "Error processing dataset {$name}: ",
                'error' => $e->getMessage(),
            ];
        }
    }

    private function runDatasetInRangeDate(string $name, $dataset, $endDateTime, $sourceTable, $targetTable, $uniqueBy, $jobName, int $runId): array
    {
        try {

            $watermark = $this->getLastWatermark($jobName);
            $maxWatermark = $watermark;

            /*if ($endDateTime <= $maxWatermark) {
                return [
                    'status' => 'success',
                    'run_id' => $runId,
                    'message' => "Successfully running ETL job for dataset: {$name}",
                    'error' => null,
                ];
            }*/
            $query = $this->oltpConnection->source()
                ->table($sourceTable)
                ->where('updated_at', '<', $endDateTime);
            $maxWatermark = $this->runEtl($query, $dataset, $targetTable, $uniqueBy, $maxWatermark, $runId);
            Log::info("Completed ETL job for dataset: {$name} up to date: {$endDateTime}, new watermark: {$maxWatermark}");
            return [
                'status' => 'success',
                'run_id' => $runId,
                'message' => "Successfully running ETL job for dataset: {$name}",
                'error' => null,
            ];
        }catch (\Exception $e) {
            DB::table('etl_runs')
                ->where('id', $runId)
                ->update([
                    'job_name' => $dataset->definition()['job_name'],
                    'status' => 'failed',
                    'started_at' => now(),
                    'error' => $e->getMessage()
                ]);
            Log::info("Error processing dataset {$name}: " . $e->getMessage());
            return [
                'status' => 'failed',
                'run_id' => $runId,
                'message' => "Error processing dataset {$name}: ",
                'error' => $e->getMessage(),
            ];
        }
    }

    private function runEtl(Builder $query, $dataset, mixed $targetTable, mixed $uniqueBy, ?string $maxWatermark, int $runId): mixed
    {
        $query->orderBy('updated_at')
            ->chunk(1000, function ($rows) use ($dataset, $targetTable, $uniqueBy, &$maxWatermark) {

                $batch = [];

                foreach ($rows as $row) {
                    $rowArray = (array)$row;

                    $batch[] = $dataset->transform($rowArray);

                    if (!$maxWatermark || $rowArray['updated_at'] > $maxWatermark) {
                        $maxWatermark = $rowArray['updated_at'];
                    }
                }

                if (!empty($batch)) {
                    $this->upsert($targetTable, $batch, $uniqueBy);
                }
            });

        DB::table('etl_runs')
            ->where('id', $runId)
            ->update([
                'status' => 'success',
                'finished_at' => now(),
                'last_watermark' => $maxWatermark,
            ]);
        return $maxWatermark;
    }
}
