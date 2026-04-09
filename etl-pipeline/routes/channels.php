<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('etl.requests.{requestId}', function () {
    return true;
});
