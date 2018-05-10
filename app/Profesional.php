<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Profesional extends Model
{
    protected $table = 'profesionales';
    protected $primaryKey = 'id';

    public function titulos()
    {
        return $this->belongsTo('App\Titulo');
    }

    public function asignaAreas()
    {
      return $this->hasMany('App\AsignaArea');
    }

    public function asignaTribunales()
    {
      return $this->hasMany('App\AsignaTribunal');
    }

    public function exceptuarTutores()
    {
      return $this->hasMany('App\ExceptuarTutor');
    }
}
