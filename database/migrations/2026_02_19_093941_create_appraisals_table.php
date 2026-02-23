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
        Schema::create('appraisals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->foreignId('reviewer_id')->constrained('users')->cascadeOnDelete();
            $table->date('appraisal_date');
            $table->string('review_period_start');
            $table->string('review_period_end');
            $table->enum('type', ['probation', 'annual', 'mid_year', 'project'])->default('annual');
            $table->decimal('overall_rating', 3, 2)->nullable(); // 0.00 to 5.00
            $table->text('strengths')->nullable();
            $table->text('areas_for_improvement')->nullable();
            $table->text('comments')->nullable();
            $table->text('employee_comments')->nullable();
            $table->enum('status', ['draft', 'submitted', 'acknowledged', 'completed'])->default('draft');
            $table->date('submitted_at')->nullable();
            $table->date('acknowledged_at')->nullable();
            $table->timestamps();

            $table->index(['employee_id', 'status']);
            $table->index('appraisal_date');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appraisals');
    }
};
