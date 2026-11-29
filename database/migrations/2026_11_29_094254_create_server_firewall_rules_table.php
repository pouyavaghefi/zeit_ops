<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('server_firewall_rules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            // Registered servers are stored in server.json, not a relational servers table.
            $table->uuid('server_id');
            $table->unsignedSmallInteger('port');
            $table->string('protocol', 3);
            $table->string('label', 100);
            $table->string('status', 16)->default('pending');
            $table->string('last_error', 255)->nullable();
            $table->timestamp('installed_at')->nullable();
            $table->timestamp('removed_at')->nullable();
            $table->timestamps();
            $table->index(['user_id', 'server_id', 'status'], 'fw_owner_server_status_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('server_firewall_rules');
    }
};
