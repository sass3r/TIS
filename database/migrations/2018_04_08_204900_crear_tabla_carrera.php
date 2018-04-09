<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaCarrera extends Migration
{

    public function up()
    {
      Schema::create('carreras',function(Blueprint $table){
        $table->increments('id');
        $table->integer('codigo_carrea');
        $table->string('nombre');
      });
    }

    public function down()
    {
        Schema::drop('carreras');
    }
}
