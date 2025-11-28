<?php

class WeatherService {
    private $apiKey;
    private $baseUrl;

    public function __construct() {
        $this->apiKey = 'TU_OPENWEATHER_API_KEY';
        $this->baseUrl = 'https://api.openweathermap.org/data/2.5';
    }

    public function fetchCurrent($lat, $lon) {
        $url = $this->baseUrl . "/weather?lat={$lat}&lon={$lon}&units=metric&lang=es&appid=" . $this->apiKey;
        $resp = @file_get_contents($url);
        if ($resp === false) return null;
        $data = json_decode($resp, true);
        return $data;
    }

    public function process($data) {
        if (!$data) return null;
        $prec = 0;
        if (isset($data['rain']) || isset($data['snow'])) $prec = 80;
        else {
            $h = $data['main']['humidity'] ?? 0;
            $prec = ($h > 80) ? 70 : (($h > 60) ? 40 : 20);
        }
        return [
            'latitude' => $data['coord']['lat'],
            'longitude' => $data['coord']['lon'],
            'temperature' => $data['main']['temp'],
            'humidity' => $data['main']['humidity'],
            'wind_speed' => $data['wind']['speed'] ?? 0,
            'precipitation' => $prec,
            'weather_condition' => $data['weather'][0]['description'] ?? '',
            'recorded_at' => date('Y-m-d H:i:s')
        ];
    }
}
