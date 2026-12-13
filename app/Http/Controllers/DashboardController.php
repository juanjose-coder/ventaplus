<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use App\Models\Producto;
use App\Models\Venta;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $hoy = Carbon::today();

        $ventasHoy = Venta::whereDate('fecha', $hoy)->count();
        $totalHoy = Venta::whereDate('fecha', $hoy)->sum('total');
        $totalProductos = Producto::count();
        $totalClientes = Cliente::count();

        $stockBajo = Producto::whereColumn('stock', '<=', 'stock_minimo')
            ->orderBy('stock')->limit(6)->get();

        $ultimasVentas = Venta::with('cliente')->latest('fecha')->limit(6)->get();

        // Ventas de los últimos 7 días para el gráfico
        $labels = [];
        $valores = [];
        for ($i = 6; $i >= 0; $i--) {
            $dia = Carbon::today()->subDays($i);
            $labels[] = $dia->format('d/m');
            $valores[] = (float) Venta::whereDate('fecha', $dia)->sum('total');
        }

        return view('dashboard', compact(
            'ventasHoy', 'totalHoy', 'totalProductos', 'totalClientes',
            'stockBajo', 'ultimasVentas', 'labels', 'valores'
        ));
    }
}
