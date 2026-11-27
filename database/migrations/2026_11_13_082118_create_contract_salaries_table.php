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
        Schema::create('contract_salaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('contract_id')->constrained('contracts')->cascadeOnDelete();

            $table->decimal('basic_salary', 15, 2)->default(0);
            $table->decimal('allowance_position', 15, 2)->default(0);
            $table->decimal('allowance_language', 15, 2)->default(0);
            $table->decimal('allowance_transport', 15, 2)->default(0);
            $table->decimal('unfix_allowance', 15, 2)->default(0)
                  ->comment('Tunjangan tidak tetap, nilai acuan');
            $table->decimal('total_fixed', 15, 2)->default(0)
                  ->comment('basic + pos + lang + transport (snapshot untuk audit)');
            $table->timestamps();
            $table->unique('contract_id'); // 1 kontrak = 1 snapshot gaji
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contract_salaries');
    }
};
