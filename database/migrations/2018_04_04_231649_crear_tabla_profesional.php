<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaProfesional extends Migration
{

    public function up()
    {
        Schema::create('profesionales', function (Blueprint $table){
            $table->increments('id');
            $table->string('nombre');
            $table->string('apellido_paterno');
            $table->string('apellido_materno')->nullable();
            $table->string('perfil')->nullable();
            $table->enum('carga_horaria',['Tiempo Completo','Tiempo Parcial'])->nullable();
            $table->string('telefono')->nullable();
            $table->string('direccion')->nullable();
            $table->string('email')->nullable();
            $table->string('ci')->nullable();
            $table->string('fotografia')->nullable();
            $table->unsignedInteger('titulo_id')->nullable();
            $table->foreign('titulo_id')->references('id')->on('titulos');
            $table->string('nombre_cuenta')->nullable();
            $table->boolean('docente')->nullable();
            $table->boolean('estado');
            $table->string('indice')->nullable();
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
        Schema::drop('profesionales');
    }
}
