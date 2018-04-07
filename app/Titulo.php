<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Titulo extends Model
{
    protected $table = 'Titulo';

    public function profesional(){
        return $this->belongsTo('App\Profesional');
    }
}
