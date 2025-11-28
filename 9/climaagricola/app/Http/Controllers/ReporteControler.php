<?php
namespace App\Http\Controllers;
use Illuminate\Http\Request;
use App\Models\DatoClimatico;
use PDF; // barryvdh/laravel-dompdf

class ReporteController extends Controller {
    public function mensual(Request $request) {
        $desde = now()->subDays(30)->toDateString();
        $datos = DatoClimatico::where('fecha','>=',$desde)->orderBy('fecha')->get();
        $pdf = PDF::loadView('reportes.pdf', compact('datos'));
        return $pdf->download('reporte-clima-mensual.pdf');
    }
}
