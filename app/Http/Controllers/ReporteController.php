<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reporte;

class ReporteController extends Controller
{
    public function index() {
        // 1. Redirección inteligente: Si es admin, lo mandamos a su panel
        if (auth()->check() && auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        // 2. FILTRO CORREGIDO:
        // Solo mostramos los reportes donde 'resuelto' sea FALSO (0).
        // Así las fugas reparadas desaparecen del mapa del usuario también.
        $reportes = Reporte::where('resuelto', false)->get();
        
        return view('dashboard', compact('reportes'));
    }

    public function store(Request $request) {
$request->validate([
        'direccion' => 'required', // <--- Validamos que escriban algo
        'latitud' => 'required',
        'longitud' => 'required',
        'descripcion' => 'required'
    ]);

    Reporte::create([
        'user_id' => auth()->id(),
        'direccion' => $request->direccion, // <--- Guardamos la dirección
        'latitud' => $request->latitud,
        'longitud' => $request->longitud,
        'descripcion' => $request->descripcion,
        'resuelto' => false
    ]);

    return back()->with('success', '¡Reporte enviado correctamente!');
    }
}