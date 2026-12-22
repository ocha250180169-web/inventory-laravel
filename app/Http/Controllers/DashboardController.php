<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        return view('dashboard', [
            'productCount' => Product::count(),
            'categoryCount' => Category::count(),
            'supplierCount' => Supplier::count(),
            'inventoryValue' => Product::sum(DB::raw('price * stock')),
            'lowStockProducts' => Product::with('category')->lowStock()->orderBy('stock')->limit(8)->get(),
            'lowStockCount' => Product::lowStock()->count(),
            'recentMovements' => StockMovement::with(['product', 'user'])->latest()->limit(6)->get(),
        ]);
    }
}
