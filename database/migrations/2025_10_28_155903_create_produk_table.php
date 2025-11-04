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
    Schema::create('produk', function (Blueprint $table) {
        $table->id();
        $table->string('nama_produk');
        $table->integer('harga');
        $table->integer('stok');
        $table->unsignedBigInteger('id_kategori');
        $table->foreign('id_kategori')->references('id')->on('kategori')->onDelete('cascade');
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('produk');
}

};
