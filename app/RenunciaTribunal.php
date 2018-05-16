<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RenunciaTribunal extends Model
{
    protected $table = 'renuncia_tribunal';
    protected $table = ['descripcion','fecha_renuncia','asigna_tribunales_id'];
    protected $primaryKey = 'id';

    // public function asignaTribunales()
    // {
    //     return $this->belongsTo('App\AsignaTribunal');
    // }
}
