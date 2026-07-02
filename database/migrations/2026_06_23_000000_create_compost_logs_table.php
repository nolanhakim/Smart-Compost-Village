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
        Schema::create('compost_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama_penyumbang');
            $table->string('wilayah_rw');
            $table->decimal('berat_sampah', 8, 2);
            $table->string('jenis_sampah');
            $table->date('tanggal_input');
            $table->date('tanggal_panen_estimasi');
            $table->string('sync_status')->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compost_logs');
    }
};
