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
        Schema::create('salary_components', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique()
                  ->comment('Kode unik, e.g. BASIC, TUNJ_JABATAN, POT_BPJS_KES');
            $table->string('name', 100);
            $table->string('type', 20)
                  ->comment('earning, deduction, benefit, employer_contribution');
            $table->string('category', 30)->default('fixed')
                  ->comment('fixed, variable, statutory, attendance, overtime');
            // Perlakuan pajak & BPJS
            $table->boolean('is_taxable')->default(true)
                  ->comment('Apakah masuk objek PPh21');
            $table->boolean('is_bpjs_tk_base')->default(false)
                  ->comment('Apakah masuk dasar hitung BPJS TK');
            $table->boolean('is_bpjs_kes_base')->default(false)
                  ->comment('Apakah masuk dasar hitung BPJS Kesehatan');
            $table->boolean('is_thr_base')->default(false)
                  ->comment('Apakah masuk dasar hitung THR');

            // Perilaku perhitungan
            $table->string('calculation_type', 20)->default('fixed')
                  ->comment('fixed, percentage, formula');
            $table->decimal('default_amount', 15, 2)->default(0)
                  ->comment('Nilai default jika fixed');
            $table->string('formula', 255)->nullable()
                  ->comment('Formula opsional untuk calculation_type=formula');

            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->string('description', 100)->nullable();

            $table->timestamps();
            $table->softDeletes();

            $table->index(['type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('salary_components');
    }
};
