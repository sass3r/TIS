<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Modalidad extends Model
{
    protected $table = 'modalidades';
    protected $primaryKey = 'id';

    public function proyecto(){
        return $this->hasMeny('App\Perfil_proyecto');
    }

}
