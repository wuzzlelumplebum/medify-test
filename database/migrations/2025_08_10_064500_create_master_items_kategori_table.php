<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('master_items_kategori', function (Blueprint $table) {
            $table->unsignedBigInteger('master_id');
            $table->unsignedBigInteger('kategori_id');
            $table->foreign('master_id')->references('id')->on('master_items')->onDelete('cascade');
            $table->foreign('kategori_id')->references('id')->on('kategori_items')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('master_items_kategori');
    }
};
