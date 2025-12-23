<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('antrian_service', function (Blueprint $table) {
            $table->id('id_urut');
            $table->integer('nomor_urut')->default(0);
            $table->string('no_invoice', 12)->nullable();
            $table->string('id_mekanik', 100)->nullable();
            $table->string('no_police', 20)->nullable();
            $table->timestamp('waktu_service')->useCurrent();
            $table->text('deskripsi_masalah')->nullable();
            $table->string('status_service', 100)->default('pending');
            $table->string('jenis_pembayaran', 10)->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->timestamps();

            $table->foreign('id_mekanik')
                ->references('id_mekanik')
                ->on('mekanik')
                ->onDelete('set null');

            $table->foreign('no_police')
                ->references('no_police')
                ->on('kendaraan')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('antrian_service');
    }
};
