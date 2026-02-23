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
        Schema::create('employee_assets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained()->cascadeOnDelete();
            $table->string('asset_name');
            $table->string('asset_tag')->unique();
            $table->string('serial_number')->nullable();
            $table->string('category')->nullable(); // laptop, phone, monitor, etc.
            $table->string('brand')->nullable();
            $table->string('model')->nullable();
            $table->date('assigned_date');
            $table->date('expected_return_date')->nullable();
            $table->date('return_date')->nullable();
            $table->enum('status', ['assigned', 'returned', 'lost', 'damaged'])->default('assigned');
            $table->text('condition_notes')->nullable();
            $table->decimal('value', 10, 2)->nullable();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['employee_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_assets');
    }
};
