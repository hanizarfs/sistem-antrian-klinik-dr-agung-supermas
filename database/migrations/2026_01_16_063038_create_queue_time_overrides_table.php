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
        Schema::create('queue_time_overrides', function (Blueprint $table) {
            $table->id();
            $table->dateTime('date_time');                     // hari override berlaku
            $table->time('start_time')->nullable();   // sesi mulai (null = awal hari)
            $table->time('end_time')->nullable();     // sesi selesai (null = akhir hari)
            $table->integer('patient_duration');      // lama tiap pasien di sesi ini (menit)
            $table->integer('patient_count')->nullable(); // jumlah pasien awal untuk perhitungan rata-rata (opsional)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queue_time_overrides');
    }
};
