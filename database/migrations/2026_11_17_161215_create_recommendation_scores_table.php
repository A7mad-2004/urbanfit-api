<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('recommendation.tables.scores', 'recommendation_scores'), function (Blueprint $table) {
            $table->id();
            $table->morphs('recommendable');
            $table->string('algorithm', 50);
            $table->decimal('score', 12, 6);
            $table->json('meta')->nullable();
            $table->timestamps();

            $table->unique(['recommendable_type', 'recommendable_id', 'algorithm'], 'rec_scores_unique');
            $table->index('score');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('recommendation.tables.scores', 'recommendation_scores'));
    }
};