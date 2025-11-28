<?php
namespace App\Services;
use Illuminate\Support\Facades\Http;
use App\Models\DatoClimatico;

class ClimaService {
    protected $apiKey;
    protected $baseUrl;

    public function __construct(){
        $this->apiKey = config('services.openweather.key') ?? env('OPENWEATHER_API_KEY');
        $this->baseUrl = 'https://api.openweathermap.org/data/2.5';
    }

    /**
     * Obtener clima por ciudad (cache sencillo: guarda DB)
     */
    public function obtenerClimaPorCiudad(string $ciudad): array {
        $resp = Http::get("{$this->baseUrl}/weather", [
            'q' => $ciudad,
            'appid' => $this->apiKey,
            'units' => 'metric',
            'lang' => 'es'
        ]);

        if ($resp->failed()) {
            throw new \Exception('Error al consultar OpenWeather: ' . $resp->status());
        }

        $data = $resp->json();

        // Guardar resumen en DB (opcional)
        DatoClimatico::create([
            'ciudad' => $data['name'] ?? $ciudad,
            'latitud' => $data['coord']['lat'] ?? null,
            'longitud' => $data['coord']['lon'] ?? null,
            'temperatura' => $data['main']['temp'] ?? null,
            'humedad' => $data['main']['humidity'] ?? null,
            'velocidad_viento' => $data['wind']['speed'] ?? null,
            'prob_lluvia' => $data['rain']['1h'] ?? ($data['pop'] ?? null),
            'condicion' => $data['weather'][0]['description'] ?? null,
            'fecha' => now()->toDateString(),
            'fuente' => 'OpenWeather'
        ]);

        return $data;
    }
}
