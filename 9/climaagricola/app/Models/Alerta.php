<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alerta extends Model {
    use HasFactory;
    protected $fillable = ['usuario_id','tipo','titulo','mensaje','severidad','enviada','fecha_evento'];
    protected $casts = ['enviada'=>'boolean','fecha_evento'=>'datetime'];
    public function usuario(){ return $this->belongsTo(Usuario::class,'usuario_id'); }
}
