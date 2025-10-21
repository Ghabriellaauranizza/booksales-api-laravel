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
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->text('description');
            $table->integer('price');
            $table->integer('stock');
            $table->string('cover_photo');
            // $table->unsignedBigInteger('genre_id'); // relasi ke tabel genre
            // $table->unsignedBigInteger('author_id'); // relasi ke tabel author
            $table->timestamps();

            // relasi ke tabel foreign key
            $table->foreignId('genre_id')->constrained('genres')->onDelete('cascade'); // membuat relasi terbaru
            $table->foreignId('author_id')->constrained('authors')->onDelete('cascade'); // membuat relasi terbaru

            
            // $table->foreign('genre_id')->references('id')->on('genres')->onDelete('cascade');
            // $table->foreign('author_id')->references('id')->on('authors')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('books');
    }
};
