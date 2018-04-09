<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class AsignaArea extends Model
{
    protected $table = 'asigna_areas';
    protected $fillable = ['profesional_id','area_id'];
    protected $primaryKey = 'id';

    public function profesional(){
      return $this->belongsTo('App\Profesional');
    }

    public function area(){
      return $this->belongsTo('App\Area');
    }
}
