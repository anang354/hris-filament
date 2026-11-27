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
        Schema::create('employees', function (Blueprint $table) {
            $table->id();
            $table->string('nip')->unique()->comment('Nomor induk pegawai');
            //identitas
            $table->string('nik', 20)->nullable()->comment('NIK KTP');
            $table->string('npwp', 20)->nullable();
            $table->string('bpjs_tk_number', 30)->nullable();
            $table->string('bpjs_ks_number', 30)->nullable();
            $table->string('full_name', 150);
            $table->string('gender', 10)->nullable()->comment('male, female');
            $table->string('birth_place', 100)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('religion', 30)->nullable();
            $table->string('marital_status', 20)->nullable();
            $table->string('mothers_name', 100)->nullable();
            $table->string('blood', 5)->nullable();
            $table->unsignedTinyInteger('dependents_count')->default(0)
                  ->comment('Jumlah tanggungan untuk PTKP');
            
            //Kontak & Alamat
            $table->string('email', 100)->nullable();
            $table->string('phone', 20)->nullbale();
            $table->text('ktp_address')->nullable();
            $table->text('current_address')->nullable();
            
            //Kepegawaian
            $table->foreignId('department_id')->nullable()
                ->constrained('departments')->nullOnDelete();
            $table->foreignId('position_id')->nullable()
                  ->constrained('positions')->nullOnDelete();
            $table->date('join_date');
            $table->date('exit_date')->nullable();
            $table->string('exit_reason', 100)->nullable();
            $table->string('status', 20)->default('active')
                  ->comment('active, inactive, resigned, terminated, retired');

            // Emergency Contact
            $table->string('emergency_contact_name', 100)->nullable();
            $table->string('emergency_contact_phone', 20)->nullable();
            $table->string('emergency_contact_relation', 50)->nullable();
            //Education
            $table->string('last_education_level', 30)->nullable();
            // Bank (untuk transfer gaji)
            $table->string('bank_name', 50)->nullable();
            $table->string('bank_account_number', 30)->nullable();
            // Pajak & BPJS
            $table->string('ptkp_status', 10)->nullable()
                  ->comment('TK/0, K/0, K/1, K/2, K/3, dst');
            $table->string('photo')->nullable();
            $table->timestamps();
            $table->softDeletes();
            
            // Indexing
            $table->index('full_name');
            $table->index('department_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('employees');
    }
};
