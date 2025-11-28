<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Cultivo extends Model {
    use HasFactory;
    protected $fillable = ['nombre','descripcion','dias_siembra','dias_cosecha','temp_min','temp_max','humedad_min','humedad_max','activo'];
    protected $casts = ['temp_min'=>'decimal:2','temp_max'=>'decimal:2','activo'=>'boolean'];

    public function esOptimoParaClima($temperatura, $humedad){
        return $temperatura >= $this->temp_min && $temperatura <= $this->temp_max
            && $humedad >= $this->humedad_min && $humedad <= $this->humedad_max;
    }
}
