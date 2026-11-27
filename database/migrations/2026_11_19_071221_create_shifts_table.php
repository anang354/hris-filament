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
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique()
                  ->comment('Kode shift, e.g. PAGI, SIANG, MALAM');
            $table->string('name', 50);
            // Jam kerja (template)
            $table->time('start_time')
                  ->comment('Jam masuk shift');
            $table->time('end_time')
                  ->comment('Jam pulang shift');

            // Cross-day handling
            $table->boolean('is_cross_day')->default(false);

            // Toleransi
            $table->unsignedSmallInteger('late_tolerance_minutes')->default(0)
                  ->comment('Menit toleransi sebelum dianggap telat masuk');
            $table->unsignedSmallInteger('early_leave_tolerance_minutes')->default(0)
                  ->comment('Menit toleransi sebelum dianggap pulang cepat');
            $table->unsignedSmallInteger('grace_period_after_end')->default(0)
                  ->comment('Menit setelah end_time sebelum clock-out dianggap lembur');

            // Break
            $table->unsignedSmallInteger('break_duration_minutes')->default(0)
                  ->comment('Durasi istirahat (dikurangkan dari working_hours)');

            // Overtime threshold
            $table->unsignedSmallInteger('min_overtime_minutes')->default(0)
                  ->comment('Minimal menit lembur agar dihitung (di bawah ini diabaikan)');
            $table->unsignedSmallInteger('max_overtime_minutes')->nullable()
                  ->comment('Batas maksimal lembur per shift (NULL = unlimited)');

            // Fleksibilitas tambahan
            $table->boolean('is_flexible')->default(false)
                  ->comment('TRUE jika jam kerja fleksibel (tidak strict start/end)');
            $table->boolean('is_active')->default(true);

            $table->timestamps();
            $table->softDeletes();

            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
