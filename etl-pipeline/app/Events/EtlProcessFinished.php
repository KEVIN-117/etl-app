<?php

namespace App\Events;

use App\Models\EtlProcessRequest;
use Illuminate\Broadcasting\Channel;
use Illuminate\Broadcasting\InteractsWithSockets;
use Illuminate\Contracts\Broadcasting\ShouldBroadcastNow;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class EtlProcessFinished implements ShouldBroadcastNow
{
    use Dispatchable;
    use InteractsWithSockets;
    use SerializesModels;

    public function __construct(public EtlProcessRequest $processRequest)
    {
    }

    public function broadcastOn(): array
    {
        return [
            new Channel("etl.requests.{$this->processRequest->request_id}"),
        ];
    }

    public function broadcastAs(): string
    {
        return 'etl.process.finished';
    }

    public function broadcastWith(): array
    {
        return [
            'request_id' => $this->processRequest->request_id,
            'status' => $this->processRequest->status,
            'message' => $this->processRequest->message,
            'result' => $this->processRequest->result,
            'error' => $this->processRequest->error,
            'started_at' => optional($this->processRequest->started_at)?->toISOString(),
            'finished_at' => optional($this->processRequest->finished_at)?->toISOString(),
        ];
    }
}
