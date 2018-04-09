<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaObjetivoespecifico extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('objetivos_especificos',function(Blueprint $table){
              $table->increments('id');
              $table->string('descripcion');
              $table->integer('proyecto_id');
              $table->foreign('proyecto_id')->references('id')->on('proyectos');
              $table->timestamp('updated_at');
              $table->timestamp('created_at');
        });
    }

    public function down()
    {
        Schema::drop('objetivos_especificos');
    }
}
