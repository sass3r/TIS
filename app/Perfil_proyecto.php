<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Perfil_proyecto extends Model
{
    protected  $table = 'proyectos';
    protected $primaryKey = 'id';

    public function modalidad(){
        return $this->belongsTo('App\Modalidad');
    }
    public function carrera(){
        return $this->belongsTo('App\Carrera');
    }
    public function area(){
        return $this->belongsTo('App\Area');
    }
    public function estudiante(){
        return $this->hasMeny('App\Estudiante');
    }
    public function objetivos_esp(){
        return $this->hasMeny('App\Objetivo_especifico');
    }

}
