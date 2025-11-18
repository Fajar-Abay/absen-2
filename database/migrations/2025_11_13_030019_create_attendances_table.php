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
       // ... di dalam method public function up()
Schema::create('attendances', function (Blueprint $table) {
    $table->id();
    $table->string('employee_id')->index(); // ID Karyawan yang diekstrak dari QR
    $table->timestamp('check_in_time');
    $table->string('photo_path'); // Path penyimpanan foto selfie
    $table->timestamps();
});
// ...
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('attendances');
    }
};
