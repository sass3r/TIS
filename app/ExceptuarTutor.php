<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ExceptuarTutor extends Model
{
    protected $table = 'exceptuar_tutores';
    protected $fillable = ['profesional_id','tutor_id'];
    protected $primaryKey = 'id';

    public function profesional()
    {
      return $this->belongsTo('App\Profesional');
    }

    public function tutor()
    {
      return $this->belongsTo('App\Tutor');
    }
}
