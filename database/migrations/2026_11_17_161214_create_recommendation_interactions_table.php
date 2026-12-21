<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('recommendation.tables.interactions', 'recommendation_interactions'), function (Blueprint $table) {
            $table->id();
            $table->nullableMorphs('user');
            // أسماء الـ index محددة بإيدنا لأن الأسماء التلقائية أطول من 64 حرف (حد MySQL)
            $table->morphs('recommendable', 'rec_interactions_recommendable_index');
            $table->string('interaction_type', 50);
            $table->json('metadata')->nullable();
            $table->decimal('weight', 8, 4)->default(1.0);
            $table->timestamp('occurred_at')->useCurrent();
            $table->timestamps();

            $table->index(['user_type', 'user_id', 'interaction_type'], 'rec_interactions_user_type_index');
            $table->index(['recommendable_type', 'recommendable_id', 'interaction_type'], 'rec_interactions_recommendable_type_index');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('recommendation.tables.interactions', 'recommendation_interactions'));
    }
};