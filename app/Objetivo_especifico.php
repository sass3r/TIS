<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Objetivo_especifico extends Model
{
    protected $table = 'objetivos_especificos';
    protected $primaryKey = 'id';

    public function proyectos(){
        return $this->belongsTo('Perfil_proyecto');
    }
}
