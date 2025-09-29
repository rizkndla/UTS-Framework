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
        Schema::create('uts', function (Blueprint $table) {
            $table->id('uts_id');         
            $table->string('nama_matkul');  
            $table->integer('jumlah_sks');  
            $table->text('keterangan');     
            $table->foreignId('user_id')
                  ->constrained()        // otomatis refer ke kolom id di tabel users
                  ->onDelete('cascade'); // kalau user dihapus, record uts ikut terhapus
            $table->timestamps();         
        }); 
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uts');
    }
};