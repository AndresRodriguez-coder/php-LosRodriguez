<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DatoClimatico extends Model {
    use HasFactory;
    protected $table = 'datos_climaticos';
    protected $fillable = ['ciudad','latitud','longitud','temperatura','humedad','velocidad_viento','prob_lluvia','condicion','fecha','fuente'];
    protected $casts = ['latitud'=>'decimal:8','longitud'=>'decimal:8','temperatura'=>'decimal:2','velocidad_viento'=>'decimal:2','fecha'=>'date'];
}
