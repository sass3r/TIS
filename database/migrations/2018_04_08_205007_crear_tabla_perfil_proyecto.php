<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaPerfilProyecto extends Migration
{
    public function up()
    {
        Schema::create('proyectos',function(Blueprint $table){
          $table->increments('id');
          $table->string('codigo_proyecto');
          $table->text('titulo');
          $table->text('descripcion')->nullable();
          $table->boolean('estado');
          $table->integer('codigo_gestion_ini_proyecto');
          $table->integer('codigo_gestion_fin_proyecto');
          $table->integer('cod_ges_fec')->nullable();
          $table->integer('fecha_registro')->nullable();
          $table->integer('cod_mod')->nullable();
          $table->integer('cod_emp')->nullable();
          $table->integer('area_emp')->nullable();
          $table->text('objetivo_general')->nullable();
          // $table->date('fecha_inicio')->nullable();
          // $table->integer('periodo')->nullable();
          //Indice de busqueda
          $table->string('indice');


          // $table->integer('carrera_id');
          // $table->foreign('carrera_id')->references('id')->on('carreras');

          // $table->integer('modalidad_id');
          // $table->foreign('modalidad_id')->references('id')->on('modalidades');

          $table->timestamp('updated_at');
          $table->timestamp('created_at');
        });
    }

    public function down()
    {
        Schema::drop('proyectos');
    }
}
