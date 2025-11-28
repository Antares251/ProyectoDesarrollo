<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Reporte;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon; // Importante para manejar fechas

class AdminController extends Controller
{
    public function index() {
        // 1. Obtener reportes para el Mapa y la Lista (Solo pendientes)
        $reportes = Reporte::where('resuelto', false)
                           ->with('user')
                           ->orderBy('created_at', 'desc')
                           ->get();

        // 2. GENERAR ESTADÍSTICAS (Resumen)
        $now = Carbon::now();

        $stats = [
            'total_historico' => Reporte::count(),
            'reparados'       => Reporte::where('resuelto', true)->count(),
            'pendientes'      => Reporte::where('resuelto', false)->count(),
            
            // Filtros de tiempo
            'semana' => Reporte::whereBetween('created_at', [$now->startOfWeek()->format('Y-m-d'), $now->endOfWeek()->format('Y-m-d')])->count(),
            'mes'    => Reporte::whereMonth('created_at', $now->month)->whereYear('created_at', $now->year)->count(),
            'anio'   => Reporte::whereYear('created_at', $now->year)->count(),
        ];

        // Calcular porcentaje de eficacia (evitando división por cero)
        $stats['eficacia'] = $stats['total_historico'] > 0 
            ? round(($stats['reparados'] / $stats['total_historico']) * 100) 
            : 0;

        return view('admin.dashboard', compact('reportes', 'stats'));
    }

    public function resolver($id) {
        $reporte = Reporte::findOrFail($id);
        $reporte->resuelto = true; 
        $reporte->save();
        return back()->with('success', '¡Reporte marcado como reparado!');
    }

    public function createAdmin(Request $request) {
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'admin'
        ]);
        return back()->with('success', 'Administrador creado');
    }
}