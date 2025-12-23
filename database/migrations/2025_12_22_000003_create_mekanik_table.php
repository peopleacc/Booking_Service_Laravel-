<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('mekanik', function (Blueprint $table) {
            $table->string('id_mekanik', 100)->primary();
            $table->string('nama', 100)->nullable();
            $table->string('status_hadir', 100)->default('aktif');
            $table->string('no_telepon', 20)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mekanik');
    }
};
