<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('website_visits', function (Blueprint $table) {

            $table->id();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('path', 500);

            $table->string('country', 100)->nullable();

            $table->string('country_code', 2)->nullable();

            $table->string('device', 50)->nullable();

            $table->string('browser', 100)->nullable();

            $table->timestamps();

            $table->index('path');
            $table->index('created_at');
            $table->index('country_code');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('website_visits');
    }
};
