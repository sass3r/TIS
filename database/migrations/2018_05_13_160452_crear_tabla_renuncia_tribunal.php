<?php

use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

class CrearTablaRenunciaTribunal extends Migration
{

  public function up()
  {
    Schema::create('renuncia_tribunales', function (Blueprint $table) {
        $table->increments('id');
        $table->text('descripcion')->nullable();
        $table->string('fecha_renuncia');
        $table->unsignedInteger('asigna_tribunales_id');
        $table->foreign('asigna_tribunales_id')->references('id')->on('asigna_tribunales');
        $table->timestamp('updated_at');
        $table->timestamp('created_at');
    });
  }

  public function down()
  {
      Schema::drop('renuncia_tribunales');
  }
}
