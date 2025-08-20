<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaAsignaTribunal extends Migration
{
  public function up()
  {
    Schema::create('asigna_tribunales', function (Blueprint $table) {
        $table->increments('id');
        $table->unsignedInteger('profesional_id');
        $table->foreign('profesional_id')->references('id')->on('profesionales');
        $table->unsignedInteger('proyecto_id');
        $table->boolean('renuncia');
        $table->foreign('proyecto_id')->references('id')->on('proyectos');
        $table->timestamp('created_at');
        $table->timestamp('updated_at');
    });
  }
  public function down()
  {
      Schema::drop('asigna_tribunales');
  }
}
