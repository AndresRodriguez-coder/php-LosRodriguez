<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Lote;
use Illuminate\Http\Request;

class LoteController extends Controller {
    public function index() {
        return response()->json(Lote::all());
    }

    public function store(Request $request) {
        $lote = Lote::create($request->all());
        return response()->json($lote, 201);
    }

    public function show(Lote $lote) {
        return response()->json($lote);
    }

    public function update(Request $request, Lote $lote) {
        $lote->update($request->all());
        return response()->json($lote);
    }

    public function destroy(Lote $lote) {
        $lote->delete();
        return response()->json(null, 204);
    }
}
