<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Reporte;

class ReporteController extends Controller
{
    public function index() {
        if (auth()->check() && auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }


        $reportes = Reporte::where('resuelto', false)->get();
        
        return view('dashboard', compact('reportes'));
    }

    public function store(Request $request) {
$request->validate([
        'direccion' => 'required',
        'latitud' => 'required',
        'longitud' => 'required',
        'descripcion' => 'required'
    ]);

    Reporte::create([
        'user_id' => auth()->id(),
        'direccion' => $request->direccion,
        'latitud' => $request->latitud,
        'longitud' => $request->longitud,
        'descripcion' => $request->descripcion,
        'resuelto' => false
    ]);

    return back()->with('success', '¡Reporte enviado correctamente!');
    }
}