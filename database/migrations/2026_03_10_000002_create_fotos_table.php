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
        Schema::create('fotos', function (Blueprint $table) {
            $table->bigIncrements('FotoID');
            $table->string('JudulFoto', 255);
            $table->text('DeskripsiFoto')->nullable();
            $table->date('TanggalUnggah')->nullable();
            $table->string('LokasiFile', 255);
            $table->unsignedBigInteger('AlbumID')->nullable();
            $table->unsignedBigInteger('UserID');
            $table->foreign('AlbumID')->references('AlbumID')->on('albums')->onDelete('set null');
            $table->foreign('UserID')->references('id')->on('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fotos');
    }
};
