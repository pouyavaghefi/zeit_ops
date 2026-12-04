<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

final class WebsitePrimarySsl extends Model
{
    protected $table = 'website_primary_ssl';

    protected $fillable = ['website_id', 'status', 'operation', 'last_error', 'checked_at', 'certificate_expires_at'];

    protected $casts = ['checked_at' => 'datetime', 'certificate_expires_at' => 'datetime'];
}
