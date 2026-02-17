<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('assessments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('session_token')->unique();
            $table->json('answers');
            $table->integer('score'); // 0-100
            $table->string('risk_status'); // safe, needs_improvement, high_risk
            $table->json('suggestions');
            $table->json('breakdown')->nullable(); // premium: detailed category scores
            $table->json('action_plan')->nullable(); // premium: step-by-step plan
            $table->json('gap_analysis')->nullable(); // premium: gap analysis
            $table->boolean('is_premium')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
