<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServerMetricSnapshot extends Model
{
    protected $fillable = [
        'user_id', 'server_id', 'cpu_percent', 'memory_total_bytes',
        'memory_used_bytes', 'disk_total_bytes', 'disk_used_bytes',
        'uptime_seconds', 'load_1', 'net_received_bytes', 'net_sent_bytes', 'services',
    ];

    protected $casts = [
        'services' => 'array',
        'cpu_percent' => 'float',
        'load_1' => 'float',
    ];
}
