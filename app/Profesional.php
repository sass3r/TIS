<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Profesional extends Model
{
    protected $table = 'Profesional';

    public function titulos(){
        return $this->hasMany('App\Titulo');
    }
}
