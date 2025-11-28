<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class SoilService {
    protected $baseUrl;

    public function __construct() {
        $this->baseUrl = env('NASA_BASE_URL', 'https://power.larc.nasa.gov/api/temporal/daily/point');
    }

    public function obtenerDatosSuelo($lat, $lon, $fecha = null) {
        $fecha = $fecha ?? date('Ymd');
        $params = [
            'parameters' => 'T2M,PRECTOT,RH2M',
            'start' => $fecha,
            'end' => $fecha,
            'latitude' => $lat,
            'longitude' => $lon,
            'format' => 'JSON',
        ];

        $response = Http::get($this->baseUrl, $params);
        if ($response->failed()) {
            return ['error' => 'No se pudo obtener datos del suelo.'];
        }

        return $response->json();
    }
}
