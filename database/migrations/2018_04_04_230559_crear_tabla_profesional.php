<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaProfesional extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('profesionales', function (Blueprint $table){
            $table->increments('id');
            $table->string('codigo_sis')->nullable();
            $table->string('ci')->nullable();
            $table->string('nombre');
            $table->string('apellido_paterno');
            $table->string('apellido_materno');
            $table->enum('carga_horaria',['Tiempo Completo','Tiempo Parcial'])->nullable();
            $table->string('nombre_cuenta')->nullable();
            $table->string('telefono')->nullable();
            $table->string('direccion')->nullable();
            $table->string('email')->nullable();
            $table->string('fotografia')->nullable();
            $table->boolean('docente');
            $table->enum('estado',['Habilitado','Deshabilitado']);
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
