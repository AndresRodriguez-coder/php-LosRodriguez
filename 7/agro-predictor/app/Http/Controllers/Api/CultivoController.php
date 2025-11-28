<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cultivo;
use Illuminate\Http\Request;

class CultivoController extends Controller {
    public function index() {
        return response()->json(Cultivo::with('lote')->get());
    }

    public function store(Request $request) {
        $cultivo = Cultivo::create($request->all());
        return response()->json($cultivo, 201);
    }

    public function show(Cultivo $cultivo) {
        return response()->json($cultivo->load('lote'));
    }

    public function update(Request $request, Cultivo $cultivo) {
        $cultivo->update($request->all());
        return response()->json($cultivo);
    }

    public function destroy(Cultivo $cultivo) {
        $cultivo->delete();
        return response()->json(null, 204);
    }
}
