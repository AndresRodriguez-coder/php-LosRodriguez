<?php
namespace App\Jobs;
use App\Models\Alerta;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;

class EnviarAlertaClima implements ShouldQueue {
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    public $alerta;

    public function __construct(Alerta $alerta) { $this->alerta = $alerta; }

    public function handle() {
        // Ejemplo: enviar email al usuario (si existe)
        $usuario = $this->alerta->usuario;
        if ($usuario && $usuario->email) {
            try {
                Mail::raw($this->alerta->mensaje, function($m) use ($usuario) {
                    $m->to($usuario->email)
                      ->subject("Alerta climática: {$this->alerta->titulo}");
                });
                $this->alerta->update(['enviada' => true]);
            } catch (\Exception $e) {
                // si falla, el job puede reintentar
                \Log::error("Error enviando alerta {$this->alerta->id}: ".$e->getMessage());
            }
        }
    }
}
