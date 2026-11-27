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
        Schema::create('employee_salary_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('employees')->cascadeOnDelete();

            // Sumber perubahan
            $table->string('source', 30)
                  ->comment('contract, amendment, raise, adjustment, demotion, promotion');
            $table->foreignId('contract_id')->nullable()
                  ->constrained('contracts')->nullOnDelete()
                  ->comment('Kontrak asal (jika source=contract/amendment)');

            // Periode berlaku
            $table->date('effective_date');
            $table->date('end_date')->nullable()
                  ->comment('NULL = masih berlaku. Diisi saat ada record baru.');

            // Nominal gaji
            $table->decimal('basic_salary', 15, 2)->default(0);
            $table->decimal('allowance_position', 15, 2)->default(0);
            $table->decimal('allowance_language', 15, 2)->default(0);
            $table->decimal('allowance_transport', 15, 2)->default(0);
            $table->decimal('unfix_allowance', 15, 2)->default(0);

            $table->decimal('total_fixed', 15, 2)->default(0)
                  ->comment('basic + pos + lang + transport');

            // Status
            $table->boolean('is_active')->default(true)
                  ->comment('Hanya 1 record aktif per employee (enforced via app/observer)');

            $table->string('reason')->nullable()
                  ->comment('Alasan perubahan: kontrak baru, kenaikan tahunan, dll');
            $table->string('notes', 100)->nullable();

            $table->timestamps();

            // Indexing untuk payroll query
            $table->index(['employee_id', 'effective_date']);
            $table->index(['employee_id', 'is_active']);
            $table->index(['effective_date', 'end_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employee_salary_histories');
    }
};
