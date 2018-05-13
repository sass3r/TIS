<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaGestion extends Migration
{

    public function up()
    {
          Schema::create('gestiones',function(Blueprint $table){
            $table->integer('codigo');
            $table->date('fecha_ini');
            $table->date('fecha_fin');
            $table->integer('periodo');

            $table->timestamp('updated_at');
            $table->timestamp('created_at');
          });

    }

    public function down()
    {
        Schema::drop('gestiones');
    }
}
