<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AreaProyecto extends Model
{
    protected $table = 'areas_proyectos';
    protected $primaryKey ='id';

    public function area(){
      return $this->belongsTo('App\PerfilProyecto');
    }
    public function proyecto(){
      return $this->belongsTo('App\Area');
    }
}
