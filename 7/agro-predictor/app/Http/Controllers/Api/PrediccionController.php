<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Prediccion;
use App\Services\MLService;
use Illuminate\Http\Request;

class PrediccionController extends Controller {
    protected $mlService;

    public function __construct(MLService $mlService) {
        $this->mlService = $mlService;
    }

    public function index() {
        return response()->json(Prediccion::with('cultivo')->get());
    }

    public function generar(Request $request) {
        $data = $request->validate([
            'cultivo_id' => 'required|integer',
            'datos_entrada' => 'required|array'
        ]);

        $resultado = $this->mlService->predecir($data['datos_entrada']);

        $prediccion = Prediccion::create([
            'cultivo_id' => $data['cultivo_id'],
            'datos_entrada' => $data['datos_entrada'],
            'resultado' => $resultado
        ]);

        return response()->json($prediccion, 201);
    }
}
