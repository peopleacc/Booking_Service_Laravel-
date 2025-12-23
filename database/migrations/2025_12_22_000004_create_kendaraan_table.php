<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kendaraan', function (Blueprint $table) {
            $table->string('no_police', 20)->primary();
            $table->string('nama_kendaraan', 50)->nullable();
            $table->string('jenis_kendaraan', 20)->nullable();
            $table->unsignedBigInteger('id_customer')->nullable();
            $table->timestamps();

            $table->foreign('id_customer')
                ->references('id_customer')
                ->on('customers')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraan');
    }
};
