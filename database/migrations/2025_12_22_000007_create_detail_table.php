<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('detail', function (Blueprint $table) {
            $table->id();
            $table->string('id_service', 100)->nullable();
            $table->unsignedBigInteger('id_urut')->nullable();
            $table->string('banyaknya', 30)->nullable();
            $table->integer('jumlah')->nullable();
            $table->timestamps();

            $table->foreign('id_service')
                ->references('id_service')
                ->on('services')
                ->onDelete('cascade');

            $table->foreign('id_urut')
                ->references('id_urut')
                ->on('antrian_service')
                ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail');
    }
};
