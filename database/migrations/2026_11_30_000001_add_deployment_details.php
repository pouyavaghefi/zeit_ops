<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void { Schema::table('website_deployments', function (Blueprint $table) { $table->json('metadata')->nullable(); $table->json('events')->nullable(); }); }
    public function down(): void { Schema::table('website_deployments', function (Blueprint $table) { $table->dropColumn(['metadata', 'events']); }); }
};
