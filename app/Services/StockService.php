<?php

namespace App\Services;

use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Business rule stok dari Inventory P4 dipusatkan di sini,
 * supaya tidak tersebar di controller maupun Blade.
 *
 *  - Stok hanya berubah lewat transaksi (stok masuk / keluar / penyesuaian).
 *  - Stok keluar tidak boleh melebihi stok yang tersedia.
 *  - Setiap transaksi mencatat stok sebelum & sesudah (jejak audit).
 *  - Seluruh proses dibungkus DB transaction + lock agar konsisten.
 */
class StockService
{
    public function record(
        Product $product,
        string $type,
        int $quantity,
        ?int $supplierId = null,
        ?string $note = null,
        ?int $userId = null,
    ): StockMovement {
        return DB::transaction(function () use ($product, $type, $quantity, $supplierId, $note, $userId) {
            // Kunci baris produk agar dua transaksi bersamaan tidak saling menimpa.
            $locked = Product::query()->whereKey($product->getKey())->lockForUpdate()->firstOrFail();
            $before = $locked->stock;

            $after = match ($type) {
                StockMovement::TYPE_IN => $before + $quantity,
                StockMovement::TYPE_OUT => $before - $quantity,
                StockMovement::TYPE_ADJUSTMENT => $quantity, // jumlah stok fisik hasil opname
                default => throw ValidationException::withMessages(['type' => 'Jenis transaksi tidak valid.']),
            };

            if ($after < 0) {
                throw ValidationException::withMessages([
                    'quantity' => "Stok tidak cukup. Stok tersedia untuk {$locked->name}: {$before}.",
                ]);
            }

            $locked->update(['stock' => $after]);

            return StockMovement::create([
                'product_id' => $locked->id,
                'supplier_id' => $type === StockMovement::TYPE_IN ? $supplierId : null,
                'user_id' => $userId,
                'type' => $type,
                'quantity' => $quantity,
                'stock_before' => $before,
                'stock_after' => $after,
                'note' => $note,
            ]);
        });
    }
}
