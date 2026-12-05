<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create(config('license-guard.table', 'license_guard_activations'), function (Blueprint $table): void {
            $table->unsignedTinyInteger('id')->primary();
            $table->longText('payload');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('license-guard.table', 'license_guard_activations'));
    }
};
