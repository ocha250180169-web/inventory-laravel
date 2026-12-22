<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockMovement;
use App\Models\Supplier;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StockMovementController extends Controller
{
    public function index(Request $request)
    {
        $movements = StockMovement::query()
            ->with(['product', 'supplier', 'user'])
            ->when($request->type, fn ($q, $type) => $q->where('type', $type))
            ->when($request->product_id, fn ($q, $id) => $q->where('product_id', $id))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('stock-movements.index', [
            'movements' => $movements,
            'products' => Product::orderBy('name')->get(['id', 'name', 'sku']),
        ]);
    }

    public function create(Request $request)
    {
        return view('stock-movements.create', [
            'products' => Product::orderBy('name')->get(),
            'suppliers' => Supplier::orderBy('name')->get(),
            'selectedProduct' => $request->product_id,
        ]);
    }

    public function store(Request $request, StockService $stockService)
    {
        $validated = $request->validate([
            'product_id' => ['required', 'exists:products,id'],
            'type' => ['required', Rule::in(array_keys(StockMovement::TYPES))],
            'quantity' => ['required', 'integer', 'min:0', 'max:1000000'],
            'supplier_id' => ['nullable', 'exists:suppliers,id'],
            'note' => [Rule::requiredIf($request->type === StockMovement::TYPE_ADJUSTMENT), 'nullable', 'max:255'],
        ]);

        // Stok masuk / keluar minimal 1; penyesuaian boleh 0 (stok fisik kosong).
        if ($validated['type'] !== StockMovement::TYPE_ADJUSTMENT && (int) $validated['quantity'] < 1) {
            return back()->withInput()->withErrors(['quantity' => 'Jumlah minimal 1.']);
        }

        $movement = $stockService->record(
            Product::findOrFail($validated['product_id']),
            $validated['type'],
            (int) $validated['quantity'],
            isset($validated['supplier_id']) ? (int) $validated['supplier_id'] : null,
            $validated['note'] ?? null,
            $request->user()->id,
        );

        return redirect()
            ->route('stock-movements.index')
            ->with('success', "Transaksi stok berhasil dicatat. Stok {$movement->product->name}: {$movement->stock_before} → {$movement->stock_after}.");
    }
}
