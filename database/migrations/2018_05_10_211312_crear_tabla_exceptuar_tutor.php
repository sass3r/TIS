<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaExceptuarTutor extends Migration
{
    public function up()
    {
        Schema::create('exceptuar_tutores', function (Blueprint $table){
            $table->increments('id');
            $table->integer('profesional_id');
            $table->foreign('profesional_id')->references('id')->on('profesionales');
            $table->integer('tutor_id');
            $table->foreign('tutor_id')->references('id')->on('tutores');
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
      Schema::drop('exceptuar_tutores');
    }
}
