<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaProyectoTutor extends Migration
{
  public function up()
  {
      Schema::create('asigna_tutores', function (Blueprint $table) {
          $table->increments('id');
          $table->unsignedInteger('tutor_id');
          $table->foreign('tutor_id')->references('id')->on('tutores');

          $table->unsignedInteger('proyecto_id');
          $table->foreign('proyecto_id')->references('id')->on('proyectos');
          // $table->boolean('tutor');
          $table->timestamp('created_at');
          $table->timestamp('updated_at');
      });
  }
  public function down()
  {
      Schema::drop('asigna_tutores');
  }

}
