<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaProyectoEstudiante extends Migration
{
  public function up()
  {
        Schema::create('proyectos_estudiantes',function(Blueprint $table){
          $table->increments('id');
          $table->unsignedInteger('proyecto_id')->nullable();
          $table->foreign('proyecto_id')->references('id')->on('proyectos');
          $table->unsignedInteger('estudiante_id')->nullable();
          $table->foreign('estudiante_id')->references('id')->on('estudiantes');

          $table->timestamp('updated_at');
          $table->timestamp('created_at');

        });

  }

  public function down()
  {
      Schema::drop('proyectos_estudiantes');
  }
}
