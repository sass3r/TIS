<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaCarrera extends Migration
{

    public function up()
    {
      Schema::create('carreras',function(Blueprint $table){
        $table->increments('id');
        $table->integer('codigo_carrea')->nullable();;
        $table->string('nombre');
        $table->timestamp('updated_at');
        $table->timestamp('created_at');
      });
    }

    public function down()
    {
        Schema::drop('carreras');
    }
}
