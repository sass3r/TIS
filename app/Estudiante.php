<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Estudiante extends Model
{
    protected $table = 'estudiantes';
    protected $primaryKey ='id';

    public function proyectoEstudiante(){
        return $this->hasMany('App\ProyectoEstudiante');
    }
}
