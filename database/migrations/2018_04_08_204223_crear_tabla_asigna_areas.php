<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaAsignaAreas extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('asigna_areas', function (Blueprint $table) {
            $table->increments('id');
            $table->integer('profesional_id');
            $table->foreign('profesional_id')->references('id')->on('profesionales');
            $table->integer('area_id')->unique();
            $table->foreign('area_id')->references('id')->on('areas');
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
        Schema::drop('asigna_areas');
    }
}
