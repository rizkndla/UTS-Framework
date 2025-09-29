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
            $table->id('uts_id');           // primary key dengan nama uts_id
            $table->string('nama_matkul');  // nama mata kuliah
            $table->integer('jumlah_sks');  // jumlah sks (angka)
            $table->text('keterangan');     // keterangan tambahan
            $table->timestamps();           // kolom created_at & updated_at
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