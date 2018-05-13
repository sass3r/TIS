<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ObjetivoEspecifico extends Model
{
    protected $table = 'objetivos_especificos';
    protected $primaryKey = 'id';

    public function proyecto(){
        return $this->belongsTo('App\PerfilProyecto');
    }
}
