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
        Schema::create('employee_salary_component_values', function (Blueprint $table) {
            $table->id();

            // FK ke employee_salary_histories — beri nama pendek eksplisit
            $table->foreignId('employee_salary_history_id')
                ->constrained('employee_salary_histories', indexName: 'fk_escv_history')
                ->cascadeOnDelete();

            // FK ke salary_components — beri nama pendek eksplisit
            $table->foreignId('salary_component_id')
                ->constrained('salary_components', indexName: 'fk_escv_component')
                ->restrictOnDelete();

            $table->decimal('amount', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();

            // Unique constraint juga beri nama pendek
            $table->unique(
                ['employee_salary_history_id', 'salary_component_id'],
                'uq_escv_history_component'
            );

            // Index untuk laporan per komponen
            $table->index('salary_component_id', 'idx_escv_component');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_salary_component_values');
    }
};
