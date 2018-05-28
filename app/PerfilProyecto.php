<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class PerfilProyecto extends Model
{
    protected $table = 'proyectos';
    protected $primaryKey = 'id';

    protected $fillable =['id','modalidad_id','titulo'];

    public function modalidad()
    {
        return $this->belongsTo('App\Modalidad');
    }
    public function areaProyecto()
    {
        return $this->hasMany('App\AreaProyecto');
    }
    public function proyectoTutor()
    {
        return $this->hasMany('App\ProyectoTutor');
    }

    public function objetivos_especificos()
    {
        return $this->hasMany('App\ObjetivoEspecifico');
    }
    // public function gestion(){
    //   return $this->belongsTo('App\Gestion');
    // }
    public function asignaTribunales()
    {
      return $this->hasMany('App\AsignaTribunal');
    }

    public function proyectoEstudiante()
    {
      return $this->hasMany('App\ProyectoEstudiante');
    }

    public function proyectoTerminado()
    {
      return $this->hasOne('App\ProyectoTerminado');
    }
}
