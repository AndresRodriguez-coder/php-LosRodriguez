<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Usuario extends Authenticatable {
    use HasFactory, Notifiable;
    protected $table = 'usuarios';
    protected $fillable = ['nombre','email','telefono','tipo','ubicacion','latitud','longitud','password','activo'];
    protected $hidden = ['password'];
    protected $casts = [
        'latitud' => 'decimal:8',
        'longitud' => 'decimal:8',
        'email_verified_at' => 'datetime',
        'activo' => 'boolean'
    ];

    public function alertas() {
        return $this->hasMany(Alerta::class, 'usuario_id');
    }
}
