<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sensor extends Model {
    use HasFactory;

    protected $fillable = ['lote_id', 'tipo', 'valor', 'fecha_registro'];

    public function lote() {
        return $this->belongsTo(Lote::class);
    }
}
