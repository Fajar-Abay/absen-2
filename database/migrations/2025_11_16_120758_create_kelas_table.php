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
      Schema::create('kelas', function (Blueprint $table) {
        $table->id();
        $table->string('tingkat');   // contoh: 10, 11, 12
        $table->unsignedBigInteger('jurusan_id'); // relasi ke jurusan
        $table->string('sub_kelas'); // contoh: 1, 2, 3, 4
        $table->timestamps();

        $table->foreign('jurusan_id')->references('id')->on('jurusans')->onDelete('cascade');
    });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kelas');
    }
};
