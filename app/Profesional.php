<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Profesional extends Model
{
    protected $table = 'profesionales';
    protected $primaryKey = 'id';

    public function titulos(){
        return $this->hasMany('App\Titulo');
    }

    public function asignaAreas(){
      return $this->hasMany('App\AsignaArea');
    }

    public function asignaTutor(){
      return $this->hasMeny('App\AsignaTutor');
    }
}
