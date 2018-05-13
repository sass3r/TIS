<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProyectoEstudiante extends Model
{
    protected $table ='proyectos_estudiantes';
    protected $primaryKey ='id';
    public function proyecto(){
      return $this->belongsTo('App\PerfilProyecto');
    }
    public function estudiante(){
      return $this->belongsTo('App\Estudiante');
    }
}
