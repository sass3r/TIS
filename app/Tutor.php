<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Tutor extends Model
{
    protected $table = 'tutores';
    protected $primaryKey = 'id';

    public function titulos()
    {
        return $this->belongsTo('App\Titulo');
    }
    public function proyectoTutor(){
      return $this->hasMany('App\ProyectoTutor');
    }
    public function exceptuarTutores()
    {
      return $this->hasMany('App\ExceptuarTutor');
    }
}
