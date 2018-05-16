<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AsignaTribunal extends Model
{
    protected $table = 'asigna_tribunales';
    protected $fillable = ['profesional_id','proyecto_id','tribunal'];
    protected $primaryKey = 'id';

    public function profesional()
    {
      return $this->belongsTo('App\Profesional');
    }

    public function proyecto()
    {
      return $this->belongsTo('App\PerfilProyecto');
    }

    // public function renunciaTribunal()
    // {
    //   return $this->hasMany('App\RenunciaTribunal');
    // }
}
