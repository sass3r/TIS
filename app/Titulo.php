<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Titulo extends Model
{
    protected $table = 'titulos';
    protected $primaryKey = 'id';

    public function profesional(){
        return $this->belongsTo('App\Profesional');
    }
}
