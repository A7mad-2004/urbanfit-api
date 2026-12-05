<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('recommendation.tables.models', 'recommendation_models'), function (Blueprint $table) {
            $table->id();
            $table->morphs('model');
            $table->json('metadata')->nullable();
            $table->timestamps();

            $table->unique(['model_type', 'model_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('recommendation.tables.models', 'recommendation_models'));
    }
};