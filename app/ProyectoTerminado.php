<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProyectoTerminado extends Model
{
    protected $table = 'proyectos_terminados';

    public function proyecto(){
      return $this->belongsTo('App\PerfilProyecto');
    }
}
