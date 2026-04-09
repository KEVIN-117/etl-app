<?php

namespace App\services\Etl\EtlRunnerService;

use App\services\Etl\OltpDatabaseConnection;
use Exception;
use Illuminate\Database\Query\Builder;
use Illuminate\Support\Facades\DB;

class Runner
{
    private OltpDatabaseConnection $oltpConnection;

    public function __construct(protected DatasetRegistry $registry, protected EtlLogger $logger)
    {
        $this->oltpConnection = OltpDatabaseConnection::getInstance();
    }

    public function run(string $options, $endDateTime): array
    {
        $this->logger->info('ETL process started', [
            'mode' => $options,
            'end_datetime' => $endDateTime,
            'datasets' => $this->registry->names(),
            'dimensions' => array_keys($this->registry->dims()),
        ]);

        $this->runDimensions();

        $responses = [];

        foreach ($this->registry->datasets() as $name => $dataset) {
            $definition = $dataset->definition();

            $sourceTable = $definition['source_table'];
            $targetTable = $definition['target_table'];
            $uniqueBy = $definition['unique_by'];
            $jobName = $definition['job_name'];

            if (empty($uniqueBy) || empty($uniqueBy[0])) {
                throw new Exception("unique_by no definido para {$jobName}");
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
        }

        $hasFailures = collect($responses)->contains(fn (array $response) => ($response['status'] ?? null) === 'failed');

        $this->logger->info('ETL process finished', [
            'mode' => $options,
            'status' => $hasFailures ? 'failed' : 'success',
            'datasets' => $responses,
        ]);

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

    private function runDataset(string $name, mixed $dataset, string $sourceTable, string $targetTable, array $uniqueBy, int $runId): array
    {
        $processedRows = 0;
        $chunkCount = 0;
        $startedAt = microtime(true);

        try {
            $this->logger->info('Dataset execution started', [
                'dataset' => $name,
                'run_id' => $runId,
                'mode' => 'full',
                'source_table' => $sourceTable,
                'target_table' => $targetTable,
                'unique_by' => $uniqueBy,
            ]);

            $this->oltpConnection->source()
                ->table($sourceTable)
                ->orderBy('id')
                ->chunk(1000, function ($chunk) use ($dataset, $name, $runId, $targetTable, $uniqueBy, &$processedRows, &$chunkCount) {
                    $chunkCount++;
                    $batch = [];
                    $chunkIds = [];

                    foreach ($chunk as $row) {
                        try {
                            $batch[] = $dataset->transform((array) $row);
                        } catch (Exception $exception) {
                            $this->logger->error('Dataset row transformation failed', [
                                'dataset' => $name,
                                'run_id' => $runId,
                                'row_id' => $row->id ?? null,
                                'source_row' => (array) $row,
                                'error' => $exception->getMessage(),
                            ]);

                            throw $exception;
                        }

                        $chunkIds[] = $row->id ?? null;
                        $processedRows++;
                    }

                    if ($batch !== []) {
                        $this->upsert($targetTable, $batch, $uniqueBy);
                    }

                    $this->logger->info('Dataset chunk processed', [
                        'dataset' => $name,
                        'run_id' => $runId,
                        'mode' => 'full',
                        'chunk' => $chunkCount,
                        'rows_in_chunk' => count($chunkIds),
                        'processed_rows_total' => $processedRows,
                        'first_source_id' => $chunkIds[0] ?? null,
                        'last_source_id' => $chunkIds !== [] ? end($chunkIds) : null,
                    ]);
                });

            DB::table('etl_runs')
                ->where('id', $runId)
                ->update([
                    'status' => 'success',
                    'records_processed' => $processedRows,
                    'finished_at' => now(),
                ]);

            $duration = round(microtime(true) - $startedAt, 3);

            $this->logger->info('Dataset execution finished', [
                'dataset' => $name,
                'run_id' => $runId,
                'mode' => 'full',
                'status' => 'success',
                'processed_rows' => $processedRows,
                'chunks' => $chunkCount,
                'duration_seconds' => $duration,
            ]);

            return [
                'status' => 'success',
                'run_id' => $runId,
                'message' => "Successfully running ETL job for dataset: {$name}",
                'processed_rows' => $processedRows,
                'chunks' => $chunkCount,
                'duration_seconds' => $duration,
                'error' => null,
            ];
        } catch (Exception $exception) {
            DB::table('etl_runs')
                ->where('id', $runId)
                ->update([
                    'status' => 'failed',
                    'records_processed' => $processedRows,
                    'errors' => $exception->getMessage(),
                    'finished_at' => now(),
                ]);

            $duration = round(microtime(true) - $startedAt, 3);

            $this->logger->error('Dataset execution failed', [
                'dataset' => $name,
                'run_id' => $runId,
                'mode' => 'full',
                'processed_rows' => $processedRows,
                'chunks' => $chunkCount,
                'duration_seconds' => $duration,
                'error' => $exception->getMessage(),
            ]);

            return [
                'status' => 'failed',
                'run_id' => $runId,
                'message' => "Error processing dataset {$name}: ",
                'processed_rows' => $processedRows,
                'chunks' => $chunkCount,
                'duration_seconds' => $duration,
                'error' => $exception->getMessage(),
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
            $startedAt = microtime(true);

            $this->logger->info('Dimension execution started', [
                'dimension' => $name,
            ]);

            $dim->run();

            $this->logger->info('Dimension execution finished', [
                'dimension' => $name,
                'duration_seconds' => round(microtime(true) - $startedAt, 3),
            ]);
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

    private function runDatasetIncremental(string $name, mixed $dataset, string $sourceTable, string $targetTable, array $uniqueBy, string $jobName, int $runId): array
    {
        $startedAt = microtime(true);

        try {
            $watermark = $this->getLastWatermark($jobName);
            $maxWatermark = $watermark;

            $this->logger->info('Dataset execution started', [
                'dataset' => $name,
                'run_id' => $runId,
                'mode' => 'incremental',
                'source_table' => $sourceTable,
                'target_table' => $targetTable,
                'unique_by' => $uniqueBy,
                'last_watermark' => $watermark,
            ]);

            $query = $this->oltpConnection->source()
                ->table($sourceTable);

            if ($watermark) {
                $query->where(function ($subQuery) use ($watermark) {
                    $subQuery->where('updated_at', '>', $watermark)
                        ->orWhere('updated_at', '=', $watermark);
                });
            }

            $stats = $this->runEtl($query, $dataset, $name, 'incremental', $targetTable, $uniqueBy, $maxWatermark, $runId);
            $duration = round(microtime(true) - $startedAt, 3);

            $this->logger->info('Dataset execution finished', [
                'dataset' => $name,
                'run_id' => $runId,
                'mode' => 'incremental',
                'status' => 'success',
                'processed_rows' => $stats['processed_rows'],
                'chunks' => $stats['chunks'],
                'last_watermark' => $watermark,
                'new_watermark' => $stats['max_watermark'],
                'duration_seconds' => $duration,
            ]);

            return [
                'status' => 'success',
                'run_id' => $runId,
                'message' => "Successfully running ETL job for dataset: {$name}",
                'processed_rows' => $stats['processed_rows'],
                'chunks' => $stats['chunks'],
                'last_watermark' => $stats['max_watermark'],
                'duration_seconds' => $duration,
                'error' => null,
            ];
        } catch (Exception $exception) {
            DB::table('etl_runs')
                ->where('id', $runId)
                ->update([
                    'status' => 'failed',
                    'errors' => $exception->getMessage(),
                    'finished_at' => now(),
                ]);

            $duration = round(microtime(true) - $startedAt, 3);

            $this->logger->error('Dataset execution failed', [
                'dataset' => $name,
                'run_id' => $runId,
                'mode' => 'incremental',
                'duration_seconds' => $duration,
                'error' => $exception->getMessage(),
            ]);

            return [
                'status' => 'failed',
                'run_id' => $runId,
                'message' => "Error processing dataset {$name}: ",
                'error' => $exception->getMessage(),
            ];
        }
    }

    private function runDatasetInRangeDate(string $name, mixed $dataset, mixed $endDateTime, string $sourceTable, string $targetTable, array $uniqueBy, string $jobName, int $runId): array
    {
        $startedAt = microtime(true);

        try {
            $watermark = $this->getLastWatermark($jobName);
            $maxWatermark = $watermark;

            $this->logger->info('Dataset execution started', [
                'dataset' => $name,
                'run_id' => $runId,
                'mode' => 'range_date',
                'source_table' => $sourceTable,
                'target_table' => $targetTable,
                'unique_by' => $uniqueBy,
                'requested_end_date' => $endDateTime,
                'last_watermark' => $watermark,
            ]);

            $query = $this->oltpConnection->source()
                ->table($sourceTable)
                ->where('updated_at', '<=', $endDateTime);

            $stats = $this->runEtl($query, $dataset, $name, 'range_date', $targetTable, $uniqueBy, $maxWatermark, $runId);
            $duration = round(microtime(true) - $startedAt, 3);

            $this->logger->info('Dataset execution finished', [
                'dataset' => $name,
                'run_id' => $runId,
                'mode' => 'range_date',
                'status' => 'success',
                'processed_rows' => $stats['processed_rows'],
                'chunks' => $stats['chunks'],
                'requested_end_date' => $endDateTime,
                'new_watermark' => $stats['max_watermark'],
                'duration_seconds' => $duration,
            ]);

            return [
                'status' => 'success',
                'run_id' => $runId,
                'message' => "Successfully running ETL job for dataset: {$name}",
                'processed_rows' => $stats['processed_rows'],
                'chunks' => $stats['chunks'],
                'last_watermark' => $stats['max_watermark'],
                'duration_seconds' => $duration,
                'error' => null,
            ];
        } catch (Exception $exception) {
            DB::table('etl_runs')
                ->where('id', $runId)
                ->update([
                    'job_name' => $dataset->definition()['job_name'],
                    'status' => 'failed',
                    'errors' => $exception->getMessage(),
                    'finished_at' => now(),
                ]);

            $duration = round(microtime(true) - $startedAt, 3);

            $this->logger->error('Dataset execution failed', [
                'dataset' => $name,
                'run_id' => $runId,
                'mode' => 'range_date',
                'requested_end_date' => $endDateTime,
                'duration_seconds' => $duration,
                'error' => $exception->getMessage(),
            ]);

            return [
                'status' => 'failed',
                'run_id' => $runId,
                'message' => "Error processing dataset {$name}: ",
                'error' => $exception->getMessage(),
            ];
        }
    }

    private function runEtl(Builder $query, mixed $dataset, string $datasetName, string $mode, string $targetTable, array $uniqueBy, ?string $maxWatermark, int $runId): array
    {
        $processedRows = 0;
        $chunkCount = 0;

        $query->orderBy('updated_at')
            ->chunk(1000, function ($rows) use ($dataset, $datasetName, $mode, $targetTable, $uniqueBy, $runId, &$maxWatermark, &$processedRows, &$chunkCount) {
                $chunkCount++;
                $batch = [];
                $chunkIds = [];

                foreach ($rows as $row) {
                    $rowArray = (array) $row;

                    try {
                        $batch[] = $dataset->transform($rowArray);
                    } catch (Exception $exception) {
                        $this->logger->error('Dataset row transformation failed', [
                            'dataset' => $datasetName,
                            'run_id' => $runId,
                            'mode' => $mode,
                            'row_id' => $rowArray['id'] ?? null,
                            'source_row' => $rowArray,
                            'error' => $exception->getMessage(),
                        ]);

                        throw $exception;
                    }

                    $chunkIds[] = $rowArray['id'] ?? null;
                    $processedRows++;

                    if (! $maxWatermark || $rowArray['updated_at'] > $maxWatermark) {
                        $maxWatermark = $rowArray['updated_at'];
                    }
                }

                if ($batch !== []) {
                    $this->upsert($targetTable, $batch, $uniqueBy);
                }

                $this->logger->info('Dataset chunk processed', [
                    'dataset' => $datasetName,
                    'run_id' => $runId,
                    'mode' => $mode,
                    'chunk' => $chunkCount,
                    'rows_in_chunk' => count($chunkIds),
                    'processed_rows_total' => $processedRows,
                    'first_source_id' => $chunkIds[0] ?? null,
                    'last_source_id' => $chunkIds !== [] ? end($chunkIds) : null,
                    'max_watermark' => $maxWatermark,
                ]);
            });

        DB::table('etl_runs')
            ->where('id', $runId)
            ->update([
                'status' => 'success',
                'records_processed' => $processedRows,
                'finished_at' => now(),
                'last_watermark' => $maxWatermark,
            ]);

        return [
            'processed_rows' => $processedRows,
            'chunks' => $chunkCount,
            'max_watermark' => $maxWatermark,
        ];
    }
}
