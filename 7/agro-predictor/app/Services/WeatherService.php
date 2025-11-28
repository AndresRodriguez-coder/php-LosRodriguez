<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class WeatherService {
    protected $apiKey;
    protected $baseUrl;

    public function __construct() {
        $this->apiKey = env('OPENWEATHER_API_KEY');
        $this->baseUrl = env('OPENWEATHER_BASE_URL', 'https://api.openweathermap.org/data/2.5');
    }

    public function obtenerClimaActual($lat, $lon) {
        $response = Http::get("{$this->baseUrl}/weather", [
            'lat' => $lat,
            'lon' => $lon,
            'appid' => $this->apiKey,
            'units' => 'metric',
            'lang' => 'es'
        ]);

        if ($response->failed()) {
            return ['error' => 'No se pudo obtener el clima.'];
        }

        return $response->json();
    }
}
