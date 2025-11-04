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
        Schema::create('videojuegos', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('plataforma');
            $table->decimal('precio', 8,2);
            $table->integer('stock');

            $table->unsignedBigInteger('desarrollador_id');
            $table->string('imagen')->nullable();

            $table->timestamps();

            $table->foreign('desarrollador_id')
                ->references('id')->on('desarrolladores')
                ->onDelete('cascade');
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videojuegos');
    }
};
