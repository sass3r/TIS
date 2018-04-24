<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaAsignaTribunal extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asigna_tribunales', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('profesional_id');
            $table->foreign('profesional_id')->references('id')->on('profesionales');
            $table->integer('proyecto_id');
            $table->foreign('proyecto_id')->references('id')->on('proyectos');
            $tsble->boolean('tribunal');
            $table->timestamp('created_at');
            $table->timestamp('updated_at');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::drop('asigna_tribunales');
    }
}
