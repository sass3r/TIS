<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Tutor extends Model
{
    protected $table = 'tutores';
    protected $primaryKey = 'id';
    protected $fillable = ['id','nombre','apellido_paterno','apellido_materno','titulo_id','indice'];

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
