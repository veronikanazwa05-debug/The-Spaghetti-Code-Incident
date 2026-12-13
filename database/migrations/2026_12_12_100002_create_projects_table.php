<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('projects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('client_id')->constrained('users')->cascadeOnDelete();
            $table->string('title', 200);
            $table->text('description');
            $table->string('category', 50)->index();
            $table->unsignedBigInteger('budget_min')->default(0);
            $table->unsignedBigInteger('budget_max')->default(0);
            $table->date('bid_deadline');
            $table->enum('status', ['open', 'closed'])->default('open')->index();
            $table->timestamps();
        });

        // Aturan bisnis di level database: budget maksimum tidak boleh lebih kecil dari minimum.
        DB::statement('ALTER TABLE projects ADD CONSTRAINT chk_projects_budget CHECK (budget_min >= 0 AND budget_max >= budget_min)');
    }

    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
