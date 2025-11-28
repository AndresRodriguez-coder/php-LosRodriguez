<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Services\ClimaService;
use Illuminate\Http\Request;

class ClimaApiController extends Controller {
    protected $clima;
    public function __construct(ClimaService $clima) { $this->clima = $clima; }

    public function obtenerClima(Request $request) {
        $ciudad = $request->query('ciudad', 'Mosquera, Colombia');
        try {
            $data = $this->clima->obtenerClimaPorCiudad($ciudad);
            return response()->json(['success'=>true,'data'=>$data]);
        } catch (\Exception $e) {
            return response()->json(['success'=>false,'message'=>$e->getMessage()], 500);
        }
    }
}
