<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        // Pastikan nama tabelnya 'menus', bukan 'films'
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            // Kolom-kolom BARU (sesuai controller Menu)
            $table->string('gambar');     
            $table->string('nama_menu');  
            $table->string('kategori');   
            $table->bigInteger('harga');  
            $table->text('deskripsi');    
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('menus');
    }
};