<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaArea extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('areas', function (Blueprint $table){
            $table->increments('id');
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->unsignedInteger('subarea_id')->nullable();
            $table->foreign('subarea_id')->references('id')->on('areas')->onDelete('set null');
            $table->string('indice');
            $table->timestamp('updated_at')->nullable();
            $table->timestamp('created_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('areas');
    }
}
