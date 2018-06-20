<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaEstudiante extends Migration
{

    public function up()
    {
        Schema::create('estudiantes',function(Blueprint $table){
            $table->increments('id');
            $table->string('codigo_sis')->nullable();
            $table->string('ci')->nullable();
            $table->string('nombre');
            $table->string('apellido_paterno');
            $table->string('apellido_materno')->nullable();
            $table->string('nombre_cuenta')->nullable();
            $table->string('telefono')->nullable();
            $table->string('direccion')->nullable();
            $table->string('email')->nullable();
            $table->string('fotografia')->nullable();
            $table->string('indice');
            //$table->string('carrera')->nullable();
            // $table->integer('proyecto_id');
            // $table->foreign('proyecto_id')->references('id')->on('proyectos');
            $table->timestamp('updated_at');
            $table->timestamp('created_at');
        });
    }

    public function down()
    {
        Schema::drop('estudiantes');
    }
}
