<?php
namespace App\Services;
use App\Models\Alerta;
use App\Models\Usuario;
use App\Jobs\EnviarAlertaClima;
use Illuminate\Support\Facades\Log;

class AlertaService {
    public function crearAlerta(int $usuarioId = null, string $tipo, string $titulo, string $mensaje, string $severidad = 'media', $fechaEvento = null) {
        $alerta = Alerta::create([
            'usuario_id' => $usuarioId,
            'tipo' => $tipo,
            'titulo' => $titulo,
            'mensaje' => $mensaje,
            'severidad' => $severidad,
            'fecha_evento' => $fechaEvento ?? now(),
            'enviada' => false
        ]);

        // Despachar job para enviar notificaciones (email / SMS)
        EnviarAlertaClima::dispatch($alerta);

        Log::info("Alerta creada: {$alerta->id} - {$titulo}");
        return $alerta;
    }

    public function verificarCondicionesClimaticas(float $temperatura, int $humedad) {
        // Lógica simple de ejemplo: si temperatura < 2 -> helada para todos
        $usuarios = Usuario::where('activo', true)->get();
        foreach ($usuarios as $usuario) {
            if ($temperatura < 2) {
                $this->crearAlerta($usuario->id, 'helada', 'Alerta de helada', "Se espera helada. Temperatura: {$temperatura}°C", 'alta');
            }
            // Añade más reglas según necesidad
        }
    }
}
