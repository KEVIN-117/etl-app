<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EtlProcessRequest extends Model
{
    protected $table = 'etl_process_requests';

    protected $fillable = [
        'request_id',
        'option',
        'end_date_time',
        'status',
        'message',
        'result',
        'error',
        'started_at',
        'finished_at',
    ];

    protected $casts = [
        'result' => 'array',
        'end_date_time' => 'datetime',
        'started_at' => 'datetime',
        'finished_at' => 'datetime',
    ];
}
