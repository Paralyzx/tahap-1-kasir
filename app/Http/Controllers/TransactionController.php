<?php

namespace App\Http\Controllers;

use App\Models\Item;
use App\Models\TransactionDetail;
use App\Models\Transaction;
// use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $items = Item::with('category')
            ->where('stock', '>', 0)
            ->latest()
            ->get();

        $cart = session()->get('cart', []);

        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['qty'];
        });

        return view('transactions.index', compact('items', 'cart', 'total'));
    }

    public function addToCart(Request $request)
    {
        $request->validate([
            'item_id' => 'required|exists:items,id',
            'qty' => 'required|integer|min:1',
        ], [
            'item_id.required' => 'Item wajib dipilih.',
            'item_id.exists' => 'Item yang dipilih tidak valid.',
            'qty.required' => 'Qty wajib diisi.',
            'qty.integer' => 'Qty harus berupa angka.',
            'qty.min' => 'Qty minimal 1.',
        ]);

        $item = Item::findOrFail($request->item_id);

        if ($request->qty > $item->stock) {
            return redirect()->back()->withErrors([
                'qty' => 'Qty melebihi stok yang tersedia.',
            ])->withInput();
        }

        $cart = session()->get('cart', []);

        if (isset($cart[$item->id])) {
            $newQty = $cart[$item->id]['qty'] + $request->qty;

            if ($newQty > $item->stock) {
                return redirect()->back()->withErrors([
                    'qty' => 'Total qty di keranjang melebihi stok yang tersedia.',
                ])->withInput();
            }

            $cart[$item->id]['qty'] = $newQty;
            $cart[$item->id]['total'] = $item->price * $newQty;
        } else {
            $cart[$item->id] = [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->price,
                'qty' => $request->qty,
                'total' => $item->price * $request->qty,
            ];
        }

        session()->put('cart', $cart);

        return redirect()->route('transactions.index')
            ->with('success', 'Item berhasil ditambahkan ke keranjang.');
    }
    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $items = Item::with('category')->where('stock', '>', 0)->latest()->get();

        return view('transactions.create', compact('items'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $filteredItems = collect($request->items)
            ->filter(function ($item) {
                return isset($item['qty']) && (int) $item['qty'] > 0;
            })
            ->values()
            ->toArray();

        if (count($filteredItems) === 0) {
            return redirect()->back()
                ->withErrors(['items' => 'Pilih minimal 1 item dengan qty lebih dari 0'])
                ->withInput();
        }

        $request->validate([
            'pay_total' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($filteredItems, $request) {
            $total = 0;

            foreach ($filteredItems as $itemData) {
                $item = Item::findOrFail($itemData['id']);
                $qty = (int) $itemData['qty'];

                if ($qty > $item->stock) {
                    abort(400, 'Stok item ' . $item->name . ' tidak mencukupi');
                }

                $subtotal = $item->price * $qty;
                $total += $subtotal;
            }

            if ((int) $request->pay_total < $total) {
                abort(400, 'Jumlah bayar kurang dari total transaksi');
            }

            $transaction = Transaction::create([
                'user_id' => Auth::id(),
                'date' => now(),
                'total' => $total,
                'pay_total' => $request->pay_total,
            ]);

            foreach ($filteredItems as $itemData) {
                $item = Item::findOrFail($itemData['id']);
                $qty = (int) $itemData['qty'];
                $subtotal = $item->price * $qty;

                TransactionDetail::create([
                    'transaction_id' => $transaction->id,
                    'item_id' => $item->id,
                    'qty' => $qty,
                    'subtotal' => $subtotal,
                ]);

                $item->decrement('stock', $qty);
            }
        });

        return redirect()->route('transactions.index');
    }

    public function removeFromCart($id)
    {
        $cart = session()->get('cart', []);

        if (isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }

        return redirect()->route('transactions.index')
            ->with('success', 'Item berhasil dihapus dari keranjang.');
    }
    /**
     * Display the specified resource.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load('user', 'details.item.category');

        return view('transactions.show', compact('transaction'));
    }

    public function updateCart(Request $request, $id)
    {
        $request->validate([
            'qty' => 'required|integer|min:1',
        ]);

        $cart = session()->get('cart', []);

        if (!isset($cart[$id])) {
            return redirect()->back();
        }

        $item = \App\Models\Item::findOrFail($id);

        if ($request->qty > $item->stock) {
            return redirect()->back()->withErrors([
                'qty' => 'Qty melebihi stok yang tersedia.',
            ]);
        }

        $cart[$id]['qty'] = $request->qty;
        $cart[$id]['total'] = $cart[$id]['price'] * $request->qty;

        session()->put('cart', $cart);

        return redirect()->back()->with('info', 'Jumlah item berhasil diupdate.');
    }
        public function history()
    {
        $transactions = Transaction::with('user')->latest()->get();

        return view('transactions.history', compact('transactions'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Transaction $transaction)
    {
        //
    }
    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Transaction $transaction)
    {
        //
    }
}
