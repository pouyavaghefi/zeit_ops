<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ServerFirewallRule extends Model
{
    protected $fillable = [
        'user_id', 'server_id', 'port', 'protocol', 'label',
        'status', 'last_error', 'installed_at', 'removed_at',
    ];

    protected $casts = [
        'installed_at' => 'datetime',
        'removed_at' => 'datetime',
    ];
}
