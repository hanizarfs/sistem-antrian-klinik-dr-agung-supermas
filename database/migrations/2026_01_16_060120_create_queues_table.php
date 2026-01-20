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
        Schema::create('queues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('doctor_schedule_id')->constrained()->cascadeOnDelete();
            $table->string('patient_name');
            $table->string('patient_phone');
            $table->string('queue_code');
            $table->integer('queue_number');
            $table->dateTime('queue_date_time');
            $table->enum('status', ['Menunggu', 'Dipanggil', 'Sedang Dilayani', 'Selesai', 'Batal', 'Lewat'])->default('Menunggu');
            $table->timestamp('called_at')->nullable();
            $table->timestamp('served_at')->nullable();
            $table->timestamp('finished_at')->nullable();
            $table->timestamp('cancelled_at')->nullable();
            $table->timestamps();
            $table->index(['doctor_schedule_id', 'queue_date_time', 'status']);
            $table->index(['queue_date_time', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('queues');
    }
};
