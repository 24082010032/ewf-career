<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dokumen_lamaran', function (Blueprint $table) {
            $table->enum('jenis', ['cv', 'surat_lamaran', 'ijazah_transkrip', 'sertifikat', 'proposal'])->change();
        });
    }
};
