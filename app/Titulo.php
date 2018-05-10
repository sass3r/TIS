<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Titulo extends Model
{
    protected $table = 'titulos';
    protected $primaryKey = 'id';

    public function profesional(){
        return $this->hasMany('App\Profesional');
    }

    public function tutor(){
        return $this->hasMany('App\Tutor');
    }
}
