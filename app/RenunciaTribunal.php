<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class RenunciaTribunal extends Model
{
    protected $table = 'renuncia_tribunales';
    protected $fillable = ['descripcion','fecha_renuncia','asigna_tribunales_id'];
    protected $primaryKey = 'id';

    public function asignaTribunales()
    {
        return $this->belongsTo('App\AsignaTribunal');
    }
}
