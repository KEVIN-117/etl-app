<?php

namespace App\Http\Controllers;

use App\Http\Requests\RunEtlRequest;
use App\Jobs\RunEtlJob;
use App\Models\EtlProcessRequest;
use App\services\Etl\EtlService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;

class EtlController extends Controller
{
    public function __construct(protected EtlService $service){}

    public function loadDataset(RunEtlRequest $request): JsonResponse
    {
        $requestId = (string) Str::uuid();
        $endDateTime = $request->input('endDateTime');

        $processRequest = EtlProcessRequest::query()->create([
            'request_id' => $requestId,
            'option' => $request->input('option', 'incremental'),
            'end_date_time' => $endDateTime,
            'status' => 'queued',
            'message' => 'ETL request accepted and queued for background processing.',
        ]);

        $res = RunEtlJob::dispatch(
            $processRequest->request_id,
            $processRequest->option,
            $endDateTime
        );

        if (!$res) {
            $processRequest->update([
                'status' => 'failed',
                'message' => 'Failed to dispatch ETL job to the queue.',
            ]);

            return response()->json([
                'request_id' => $processRequest->request_id,
                'status' => $processRequest->status,
                'message' => 'Failed to start ETL process. Please try again later.',
            ], 500);
        }

        $statusRouteName = $request->routeIs('etl.run.web')
            ? 'etl.status.web'
            : 'etl.status';

        return response()->json([
            'request_id' => $processRequest->request_id,
            'status' => $processRequest->status,
            'message' => 'ETL is running in the background. Keep waiting for completion.',
            'status_url' => route($statusRouteName, ['requestId' => $processRequest->request_id]),
            'broadcast' => [
                'channel' => "etl.requests.{$processRequest->request_id}",
                'event' => 'etl.process.finished',
            ],
        ], 202);
    }

    public function showStatus(string $requestId): JsonResponse
    {
        if (! Str::isUuid($requestId)) {
            return response()->json([
                'message' => 'ETL request not found.',
                'request_id' => $requestId,
            ], 404);
        }

        $processRequest = EtlProcessRequest::query()
            ->where('request_id', $requestId)
            ->first();

        if (! $processRequest) {
            return response()->json([
                'message' => 'ETL request not found.',
                'request_id' => $requestId,
            ], 404);
        }

        return response()->json([
            'request_id' => $processRequest->request_id,
            'status' => $processRequest->status,
            'message' => $processRequest->message,
            'result' => $processRequest->result,
            'error' => $processRequest->error,
            'started_at' => optional($processRequest->started_at)?->toISOString(),
            'finished_at' => optional($processRequest->finished_at)?->toISOString(),
        ]);
    }

    public function showHistory(): JsonResponse
    {
        $processRequest = $this->service->getHistory();

        return response()->json($processRequest);
    }
}
