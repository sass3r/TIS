<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Carrea extends Model
{
    protected  $table = 'careras';
    protected $primaryKey = 'id';

    public function proyectos(){
      return $this->hasMeny('App\Perfil_proyecto');
    }
}
