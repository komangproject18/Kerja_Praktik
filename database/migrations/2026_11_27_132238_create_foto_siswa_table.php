<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('foto_siswa', function (Blueprint $table) {
            $table->id();

            $table->foreignId('siswa_id')
                ->unique()
                ->constrained('siswa')
                ->cascadeOnDelete();

            $table->mediumText('foto')
                ->charset('binary');

            $table->string('mime_type', 100);

            $table->unsignedInteger('ukuran');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('foto_siswa');
    }
};
