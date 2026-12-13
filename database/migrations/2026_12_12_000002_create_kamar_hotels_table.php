<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamar_hotels', function (Blueprint $table) {
            $table->id('id_hotel');                               
            $table->string('gambar')->nullable();                     // gmbr (path di public/)
            $table->string('tipe_kamar', 100);                        
            $table->text('deskripsi')->nullable();                    // deskripsi untuk halaman detail
            $table->unsignedBigInteger('harga_per_malam');            
            $table->text('fasilitas');                                
            $table->enum('status', ['Tersedia', 'Terisi', 'Perawatan'])->default('Tersedia'); 
            $table->unsignedTinyInteger('kapasitas_orang');           
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamar_hotels');
    }
};