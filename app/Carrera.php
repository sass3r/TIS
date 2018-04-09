<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Carrera extends Model
{
    protected $table = 'carreras';
    protected $primaryKey = 'id';

    public function proyectos(){
      return $this->hasMany('App\PerfilProyecto');
    }
}
