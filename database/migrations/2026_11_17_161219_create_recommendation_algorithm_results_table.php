<?php

declare(strict_types=1);

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(config('recommendation.tables.algorithm_results', 'recommendation_algorithm_results'), function (Blueprint $table) {
            $table->id();
            $table->string('algorithm', 50);
            // اسم الـ index محدد بإيدنا لأن الاسم التلقائي أطول من 64 حرف (حد MySQL)
            $table->morphs('recommendable', 'rec_algorithm_results_recommendable_index');
            $table->decimal('score', 12, 6)->default(0);
            $table->json('details')->nullable();
            $table->timestamp('calculated_at')->useCurrent();
            $table->timestamps();

            $table->index('algorithm');
            $table->index(['algorithm', 'score']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists(config('recommendation.tables.algorithm_results', 'recommendation_algorithm_results'));
    }
};