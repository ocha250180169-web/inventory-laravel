<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Services\StockService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProductController extends Controller
{
    /** Kolom yang boleh dipakai untuk sorting (whitelist agar aman dari input liar). */
    private const SORTABLE = ['name', 'sku', 'price', 'stock', 'created_at'];

    public function index(Request $request)
    {
        $sort = in_array($request->sort, self::SORTABLE, true) ? $request->sort : 'name';
        $direction = $request->direction === 'desc' ? 'desc' : 'asc';

        $products = Product::query()
            ->with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('sku', 'like', "%{$search}%");
                });
            })
            ->when($request->category_id, function ($query, $categoryId) {
                $query->where('category_id', $categoryId);
            })
            ->when($request->status === 'low', fn ($query) => $query->lowStock())
            ->orderBy($sort, $direction)
            ->paginate(10)
            ->withQueryString();

        return view('products.index', [
            'products' => $products,
            'categories' => Category::orderBy('name')->get(),
            'sort' => $sort,
            'direction' => $direction,
        ]);
    }

    public function create()
    {
        return view('products.create', ['categories' => Category::orderBy('name')->get()]);
    }

    public function store(Request $request, StockService $stockService)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['required', 'max:50', 'unique:products,sku'],
            'name' => ['required', 'max:150'],
            'price' => ['required', 'numeric', 'min:0'],
            'stock' => ['required', 'integer', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
        ]);

        DB::transaction(function () use ($validated, $stockService, $request) {
            $initialStock = (int) $validated['stock'];
            $product = Product::create([...$validated, 'stock' => 0]);

            // Stok awal dicatat sebagai transaksi agar riwayat stok lengkap.
            if ($initialStock > 0) {
                $stockService->record($product, StockMovement::TYPE_IN, $initialStock, null, 'Stok awal', $request->user()->id);
            }
        });

        return redirect()->route('products.index')->with('success', 'Produk berhasil disimpan.');
    }

    public function show(Product $product)
    {
        $product->load('category');
        $movements = $product->stockMovements()->with(['supplier', 'user'])->latest()->limit(10)->get();

        return view('products.show', compact('product', 'movements'));
    }

    public function edit(Product $product)
    {
        return view('products.edit', [
            'product' => $product,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Product $product)
    {
        // 'stock' sengaja tidak ikut: stok hanya berubah lewat transaksi stok.
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'sku' => ['required', 'max:50', Rule::unique('products', 'sku')->ignore($product->id)],
            'name' => ['required', 'max:150'],
            'price' => ['required', 'numeric', 'min:0'],
            'minimum_stock' => ['required', 'integer', 'min:0'],
        ]);

        $product->update($validated);

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        // Aturan bisnis: produk yang sudah punya riwayat transaksi tidak boleh dihapus.
        if ($product->stockMovements()->exists()) {
            return back()->with('error', "Produk \"{$product->name}\" tidak dapat dihapus karena sudah memiliki riwayat transaksi stok.");
        }

        $product->delete();

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }
}
