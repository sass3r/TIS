<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaAreProyecto extends Migration
{
  public function up()
  {
        Schema::create('areas_proyectos',function(Blueprint $table){
          $table->increments('id');
          $table->unsignedInteger('proyecto_id');
          $table->foreign('proyecto_id')->references('id')->on('proyectos');

          $table->unsignedInteger('area_id');
          $table->foreign('area_id')->references('id')->on('areas');

          $table->timestamp('updated_at');
          $table->timestamp('created_at');
        });

  }

  public function down()
  {
      Schema::drop('areas_proyectos');
  }
}
