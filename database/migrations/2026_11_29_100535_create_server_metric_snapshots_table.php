<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('server_metric_snapshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->uuid('server_id');
            $table->decimal('cpu_percent', 5, 1);
            $table->unsignedBigInteger('memory_total_bytes');
            $table->unsignedBigInteger('memory_used_bytes');
            $table->unsignedBigInteger('disk_total_bytes');
            $table->unsignedBigInteger('disk_used_bytes');
            $table->unsignedBigInteger('uptime_seconds');
            $table->decimal('load_1', 9, 2);
            $table->unsignedBigInteger('net_received_bytes');
            $table->unsignedBigInteger('net_sent_bytes');
            $table->json('services');
            $table->timestamps();
            $table->index(['user_id', 'server_id', 'created_at'], 'server_metrics_owner_history_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('server_metric_snapshots');
    }
};
