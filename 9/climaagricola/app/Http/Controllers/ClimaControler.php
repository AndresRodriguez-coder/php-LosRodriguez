<?php
namespace App\Http\Controllers;
use App\Services\ClimaService;
use Illuminate\Http\Request;

class ClimaController extends Controller {
    protected $clima;
    public function __construct(ClimaService $clima) { $this->clima = $clima; }

    public function dashboard(Request $request) {
        $ciudad = $request->get('ciudad', 'Mosquera, Colombia');
        $clima = $this->clima->obtenerClimaPorCiudad($ciudad);
        return view('dashboard', compact('clima','ciudad'));
    }

    public function mapa() {
        $ciudades = [
            ['nombre'=>'Mosquera','lat'=>4.7058,'lng'=>-74.2302],
            ['nombre'=>'Bogotá','lat'=>4.7110,'lng'=>-74.0721],
            ['nombre'=>'Facatativa','lat'=>4.8144,'lng'=>-74.3556]
        ];
        $datos = [];
        foreach ($ciudades as $c) {
            $datos[] = [
                'nombre'=>$c['nombre'],
                'lat'=>$c['lat'],
                'lng'=>$c['lng'],
                'temp' => $this->clima->obtenerClimaPorCiudad($c['nombre'])['main']['temp'] ?? null,
            ];
        }
        return view('mapa', compact('datos'));
    }
}
