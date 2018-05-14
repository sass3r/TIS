<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaRenunciaTribunal extends Migration
{

  public function up()
  {
    Schema::create('renuncia_tribunal', function (Blueprint $table) {
        $table->increments('id');
        $table->text('descripcion')->nullable();
        $table->date('fecha_renuncia');
        $table->boolean('renuncia');
        $table->integer('asigna_tribunales_id');
        $table->foreign('asigna_tribunales_id')->references('id')->on('asigna_tribunales');
        $table->timestamp('updated_at');
        $table->timestamp('created_at');
    });
  }

  public function down()
  {
      Schema::drop('renuncia_tribunal');
  }
}
