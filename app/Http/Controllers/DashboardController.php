<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Warehouse;
use App\Models\StockMovement;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard.index', [
            'totalBarang' => Product::count(),
            'totalGudang' => Warehouse::count(),
            'barangMasuk' => StockMovement::where('type', 'in')->sum('quantity'),
            'barangKeluar' => StockMovement::where('type', 'out')->sum('quantity'),
        ]);
    }
}

