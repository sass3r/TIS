<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PerfilProyecto extends Model
{
    protected $table = 'proyectos';
    protected $primaryKey = 'id';

    protected $fillable =['id','modalidad_id','titulo'];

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
    public function asignaTutor(){
      return $this->hasMany('App\AsignaTutor');
    }
    public function asignaTribunales(){
      return $this->hasMany('App\AsignaTribunal');
    }

}
