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
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();

            // Waktu pelayanan untuk 1 pasien default yang digunakan untuk menentukan rata rata pelayanan
            $table->integer('initial_patient_duration')->nullable()->default(10);

            // Jumlah pasien untuk defualt yang digunakan untuk menentukan rata rata pelayanan
            $table->integer('initial_patient_count')->nullable()->default(1);

            // Apakah sistem antrian aktif
            $table->boolean('is_queue_active')->default(true);

            // Jeda antar pasien (misal 1–2 menit untuk persiapan)
            $table->integer('break_time')->nullable()->default(0);

            // Opsi perhitungan quota otomatis jika doctor_schedules.quota kosong
            // Contoh: total menit / average_service_time
            $table->boolean('auto_calculate_quota')->default(true);

            // Catatan tambahan / fleksibel (JSON)
            $table->json('extra_settings')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};
