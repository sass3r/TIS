<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Gestion extends Model
{
    protected $table ='gestiones';
    protected $primaryKey ='id';
    // public function proyecto(){
    //   return $this->hasMany('App\PerfilProyecto');
    // }
}
