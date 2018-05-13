<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ProyectoTutor extends Model
{
    protected $table = 'asigna_tutores';
    protected $primaryKey = 'id';

    public function profesional(){
      return $this->belongsTo('App\Profesional');
    }
    public function proyecto(){
      return $this->belongsTo('App\PerfilProyecto');
    }
}
