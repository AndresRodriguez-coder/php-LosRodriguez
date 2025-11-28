<?php
namespace App\Console\Commands;
use Illuminate\Console\Command;
use App\Services\ClimaService;
use App\Services\AlertaService;

class VerificarClima extends Command {
    protected $signature = 'clima:verificar {ciudad=Mosquera, Colombia}';
    protected $description = 'Verifica condiciones climáticas y crea alertas';
    protected $climaService;
    protected $alertaService;

    public function __construct(ClimaService $climaService, AlertaService $alertaService) {
        parent::__construct();
        $this->climaService = $climaService;
        $this->alertaService = $alertaService;
    }

    public function handle() {
        $ciudad = $this->argument('ciudad');
        $this->info("Consultando clima para: {$ciudad}");
        try {
            $data = $this->climaService->obtenerClimaPorCiudad($ciudad);
            $temp = $data['main']['temp'] ?? null;
            $hum = $data['main']['humidity'] ?? null;
            $this->alertaService->verificarCondicionesClimaticas($temp, $hum);
            $this->info("Verificación completada. Temp: {$temp}°C | Humedad: {$hum}%");
        } catch (\Exception $e) {
            $this->error('Error: '.$e->getMessage());
        }
    }
}
