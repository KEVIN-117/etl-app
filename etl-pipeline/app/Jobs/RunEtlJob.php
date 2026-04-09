<?php

namespace App\Jobs;

use App\Events\EtlProcessFinished;
use App\Models\EtlProcessRequest;
use App\services\Etl\EtlRunnerService\Runner;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Throwable;

class RunEtlJob implements ShouldQueue
{
    use Dispatchable;
    use InteractsWithQueue;
    use Queueable;
    use SerializesModels;

    public function __construct(
        protected string $requestId,
        protected string $option,
        protected ?string $endDateTime = null
    )
    {
        $this->onConnection('database');
        $this->onQueue('etl');
    }

    public function handle(Runner $runner): void
    {
        $processRequest = $this->findProcessRequest();

        $processRequest->update([
            'status' => 'processing',
            'message' => 'ETL is currently processing in the background.',
            'started_at' => now(),
            'error' => null,
        ]);

        try {
            $result = $runner->run($this->option, $this->endDateTime);

            $processRequest->refresh();
            $processRequest->update([
                'status' => $result['status'] ?? 'success',
                'message' => $result['message'] ?? 'ETL finished successfully.',
                'result' => $result,
                'error' => $result['error'] ?? null,
                'finished_at' => now(),
            ]);

            event(new EtlProcessFinished($processRequest->fresh()));
        } catch (Throwable $exception) {
            $processRequest->update([
                'status' => 'failed',
                'message' => 'ETL processing failed.',
                'error' => $exception->getMessage(),
                'finished_at' => now(),
            ]);

            event(new EtlProcessFinished($processRequest->fresh()));

            throw $exception;
        }
    }

    public function failed(?Throwable $exception): void
    {
        $processRequest = EtlProcessRequest::query()
            ->where('request_id', $this->requestId)
            ->first();

        if (! $processRequest) {
            return;
        }

        $processRequest->update([
            'status' => 'failed',
            'message' => 'ETL processing failed.',
            'error' => $exception?->getMessage(),
            'finished_at' => now(),
        ]);

        event(new EtlProcessFinished($processRequest->fresh()));
    }

    private function findProcessRequest(): EtlProcessRequest
    {
        return EtlProcessRequest::query()
            ->where('request_id', $this->requestId)
            ->firstOrFail();
    }
}
