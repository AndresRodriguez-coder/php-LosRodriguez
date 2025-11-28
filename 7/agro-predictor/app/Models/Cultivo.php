<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cultivo extends Model {
    use HasFactory;

    protected $fillable = ['lote_id', 'tipo', 'variedad', 'fecha_siembra'];

    public function lote() {
        return $this->belongsTo(Lote::class);
    }

    public function predicciones() {
        return $this->hasMany(Prediccion::class);
    }
}
