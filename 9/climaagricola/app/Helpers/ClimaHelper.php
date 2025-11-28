<?php
namespace App\Helpers;

class ClimaHelper {
    public static function convertirCelsiusAFahrenheit(float $c): float {
        return round(($c * 9/5) + 32, 1);
    }

    public static function interpretarCondicion(string $codigoOrText): string {
        // si viene código, mapear; si texto, devolver capitalizado
        $map = [
            '01d'=>'Soleado','02d'=>'Parcialmente nublado','03d'=>'Nublado',
            '09d'=>'Lluvia ligera','10d'=>'Lluvia','11d'=>'Tormenta','50d'=>'Niebla'
        ];
        return $map[$codigoOrText] ?? ucfirst($codigoOrText);
    }

    public static function calcularIndiceUV(float $latitud, $fecha = null): float {
        $dia = $fecha ? (int)date('z', strtotime($fecha)) : (int)date('z');
        $indice = abs(sin(deg2rad($latitud))) * (1 + 0.3 * cos(2 * pi() * $dia / 365));
        return round($indice * 10, 1);
    }
}
