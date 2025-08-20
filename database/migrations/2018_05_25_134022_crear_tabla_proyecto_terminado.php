<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaProyectoTerminado extends Migration
{
  public function up()
  {
    Schema::create('proyectos_terminados', function (Blueprint $table) {
        $table->increments('id');
        //$table->text('descripcion')->nullable();
        $table->date('fecha_defenza');
        $table->date('fecha_culminacion');
        $table->unsignedInteger('proyecto_id');
        $table->foreign('proyecto_id')->references('id')->on('proyectos');
        $table->timestamp('updated_at');
        $table->timestamp('created_at');
    });
  }

  public function down()
  {
      Schema::drop('proyectos_terminados');
  }
}
