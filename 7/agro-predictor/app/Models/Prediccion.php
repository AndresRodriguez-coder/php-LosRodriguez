<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prediccion extends Model {
    use HasFactory;

    protected $fillable = ['cultivo_id', 'datos_entrada', 'resultado'];

    protected $casts = [
        'datos_entrada' => 'array',
    ];

    public function cultivo() {
        return $this->belongsTo(Cultivo::class);
    }
}
