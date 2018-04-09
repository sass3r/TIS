<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaModalidad extends Migration
{
    public function up()
    {
      Schema::create('modalidades', function (Blueprint $table){
          $table->increments('id');
          $table->string('nombre');
          $table->text('descripcion')->nullable();
          $table->timestamp('updated_at')->nullable();
          $table->timestamp('created_at')->nullable();
      });
    }
    public function down()
    {
        Schema::drop('modalidades');
    }
}
