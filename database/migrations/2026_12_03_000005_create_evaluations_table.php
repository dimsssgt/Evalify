<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('assignment_id')->constrained('assignments')->cascadeOnDelete();
            $table->foreignId('evaluator_id')->constrained('employees');
            $table->unsignedTinyInteger('quality_score');
            $table->unsignedTinyInteger('timeliness_score');
            $table->unsignedTinyInteger('activity_score');
            $table->unsignedTinyInteger('contribution_score');
            $table->decimal('total_score', 5, 2)->default(0);
            $table->text('notes')->nullable();
            $table->date('evaluation_date');
            $table->enum('status', ['draft', 'submitted'])->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('evaluations');
    }
};
