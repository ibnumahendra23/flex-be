<?php

use Illuminate\Support\Facades\Broadcast;

Broadcast::channel('support.{id}', function ($support, $id) {
    return $support->id === $id;
});
