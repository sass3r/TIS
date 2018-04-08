<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaTitulo extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('titulos', function (Blueprint $table){
            $table->increments('id');
            $table->integer('profesional_id');
            $table->foreign('profesional_id')->references('id')->on('profesionales');
            $table->string('profesion')->nullable();
            $table->enum('grado_academico',['Lic.','Ing.','Msc.','Msc. Lic.','Msc. Ing.','PhD.']);
            $table->timestamp('updated_at');
            $table->timestamp('created_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('titulos');
    }
}
