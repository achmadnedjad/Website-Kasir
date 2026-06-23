<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTransactionRequest;
use App\Models\Product;
use App\Models\Transaction;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class CashierController extends Controller
{
    public function index(): View
    {
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->when(request('search'), fn ($query, $search) => $query->where('name', 'like', "%{$search}%"))
            ->orderBy('name')
            ->get();

        return view('cashier.index', compact('products'));
    }

    public function search(): JsonResponse
    {
        $products = Product::with('category')
            ->where('stock', '>', 0)
            ->where('name', 'like', '%'.request('q').'%')
            ->limit(20)
            ->get();

        return response()->json($products);
    }

    public function store(StoreTransactionRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $transaction = DB::transaction(function () use ($data) {
            $items = collect($data['items'])
                ->groupBy('product_id')
                ->map(fn ($rows, $productId) => [
                    'product_id' => (int) $productId,
                    'quantity' => $rows->sum('quantity'),
                ])
                ->values();
            $products = Product::whereIn('id', $items->pluck('product_id'))->lockForUpdate()->get()->keyBy('id');
            $subtotal = 0;

            foreach ($items as $item) {
                $product = $products[$item['product_id']] ?? null;

                if (! $product || $product->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'items' => "Stok produk {$product?->name} tidak mencukupi.",
                    ]);
                }

                $subtotal += $product->price * $item['quantity'];
            }

            if ($data['paid_amount'] < $subtotal) {
                throw ValidationException::withMessages([
                    'paid_amount' => 'Jumlah pembayaran kurang dari total transaksi.',
                ]);
            }

            $transaction = Transaction::create([
                'invoice_number' => $this->generateInvoiceNumber(),
                'user_id' => auth()->id(),
                'subtotal' => $subtotal,
                'total' => $subtotal,
                'paid_amount' => $data['paid_amount'],
                'change_amount' => $data['paid_amount'] - $subtotal,
                'transaction_date' => now(),
            ]);

            foreach ($items as $item) {
                $product = $products[$item['product_id']];
                $lineSubtotal = $product->price * $item['quantity'];

                $transaction->details()->create([
                    'product_id' => $product->id,
                    'product_name' => $product->name,
                    'price' => $product->price,
                    'quantity' => $item['quantity'],
                    'subtotal' => $lineSubtotal,
                ]);

                $product->decrement('stock', $item['quantity']);
            }

            return $transaction;
        });

        return redirect()->route('transactions.show', $transaction)->with('success', 'Transaksi berhasil disimpan.');
    }

    private function generateInvoiceNumber(): string
    {
        $prefix = 'INV-'.now()->format('Ymd').'-';
        $latest = Transaction::where('invoice_number', 'like', $prefix.'%')->latest('id')->first();
        $next = $latest ? ((int) str_replace($prefix, '', $latest->invoice_number)) + 1 : 1;

        return $prefix.str_pad((string) $next, 5, '0', STR_PAD_LEFT);
    }
}
