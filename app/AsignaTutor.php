<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AsignaTutor extends Model
{
    protected $table = 'asignartutores';
    protected $primaryKey = 'id';

    public function profesional(){
      return $this->belongsTo('App\Profesional');
    }
    public function proyecto(){
      return $this->belongsTo('App\PerfilProyecto');
    }
}
