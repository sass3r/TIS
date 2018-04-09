<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PerfilProyecto extends Model
{
    protected $table = 'proyectos';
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
    public function estudiantes(){
        return $this->hasMany('App\Estudiante');
    }
    public function objetivos_especificos(){
        return $this->hasMany('App\ObjetivoEspecifico');
    }

}
