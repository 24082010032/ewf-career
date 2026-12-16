<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lamaran', function (Blueprint $table) {
            $table->string('semester', 20)->nullable();
            $table->string('durasi_magang', 20)->nullable();
            $table->string('gaji_harapan', 40)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('lamaran', fn (Blueprint $table) => $table->dropColumn(['semester', 'durasi_magang', 'gaji_harapan']));
    }
};
