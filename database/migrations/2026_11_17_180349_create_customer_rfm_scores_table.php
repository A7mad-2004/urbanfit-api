<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('customer_rfm_scores', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->integer('recency')->nullable();
            $table->integer('frequency')->default(0);
            $table->decimal('monetary', 12, 2)->default(0);
            $table->tinyInteger('r_score')->default(0);
            $table->tinyInteger('f_score')->default(0);
            $table->tinyInteger('m_score')->default(0);
            $table->string('rfm_score', 3)->nullable();
            $table->string('segment')->nullable();
            $table->timestamp('analyzed_at')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customer_rfm_scores');
    }
};
