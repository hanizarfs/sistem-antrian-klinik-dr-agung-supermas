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
        Schema::create('patient_histories', function (Blueprint $table) {
            $table->id();

            // Referensi antrean / kunjungan pasien
            $table->foreignId('queue_id')->constrained('queues')->cascadeOnDelete();

            $table->string('patient_name');
            $table->string('patient_phone')->nullable();

            $table->foreignId('doctor_id')->constrained()->cascadeOnDelete();
            $table->foreignId('polyclinic_id')->constrained()->cascadeOnDelete();

            $table->dateTime('visit_date_time');
            $table->string('notes', 500)->nullable(); // Catatan medis / pelayanan

            $table->timestamps();

            $table->index(['doctor_id', 'polyclinic_id', 'visit_date_time'], 'doc_pathis_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('patient_histories');
    }
};
