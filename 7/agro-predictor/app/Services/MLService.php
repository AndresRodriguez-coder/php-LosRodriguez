<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class MLService {
    protected $baseUrl;

    public function __construct() {
        $this->baseUrl = env('ML_API_URL', 'http://localhost:5000');
    }

    public function predecir(array $datos) {
        $response = Http::post("{$this->baseUrl}/predict", $datos);

        if ($response->failed()) {
            return 0;
        }

        return $response->json()['resultado'] ?? 0;
    }
}
