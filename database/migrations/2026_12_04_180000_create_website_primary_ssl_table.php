<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('website_primary_ssl', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('website_id')->unique()->constrained('websites')->cascadeOnDelete();
            $table->string('status', 30)->default('unchecked');
            $table->string('operation', 20)->nullable();
            $table->string('last_error', 500)->nullable();
            $table->timestamp('checked_at')->nullable();
            $table->timestamp('certificate_expires_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('website_primary_ssl'); }
};
