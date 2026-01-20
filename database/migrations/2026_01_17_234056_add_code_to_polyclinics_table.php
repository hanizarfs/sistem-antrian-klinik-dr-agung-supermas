<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('polyclinics', function (Blueprint $table) {
            $table->string('code', 10)
                ->nullable()
                ->after('name');
        });

        // OPTIONAL: set unique setelah data lama dibersihkan
        // Schema::table('polyclinics', function (Blueprint $table) {
        //     $table->unique('code');
        // });
    }

    public function down(): void
    {
        Schema::table('polyclinics', function (Blueprint $table) {
            $table->dropColumn('code');
        });
    }
};
