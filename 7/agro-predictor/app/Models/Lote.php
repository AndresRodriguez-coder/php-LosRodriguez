<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Lote extends Model {
    use HasFactory;

    protected $fillable = ['nombre', 'area', 'ubicacion'];

    public function cultivos() {
        return $this->hasMany(Cultivo::class);
    }

    public function sensores() {
        return $this->hasMany(Sensor::class);
    }
}
