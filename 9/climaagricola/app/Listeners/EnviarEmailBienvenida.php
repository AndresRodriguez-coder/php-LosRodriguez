<?php
namespace App\Listeners;
use App\Events\UsuarioRegistrado;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Mail;

class EnviarEmailBienvenida implements ShouldQueue {
    use InteractsWithQueue;
    public function handle(UsuarioRegistrado $event) {
        $usuario = $event->usuario;
        Mail::raw("Bienvenido {$usuario->nombre} a la Plataforma Agrícola", function($m) use ($usuario) {
            $m->to($usuario->email)->subject('Bienvenido a AgroClima');
        });
    }
}
