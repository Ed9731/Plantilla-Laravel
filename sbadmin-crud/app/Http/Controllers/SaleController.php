<?php

namespace App\Http\Controllers;
use App\Models\{Sale, SaleItem, Product, Seller, Customer};
use Illuminate\Http\Request;
use App\Http\Requests\SaleRequest;
use Illuminate\Support\Facades\DB;

class SaleController extends Controller
{
    public function index()
    {
        $q = request('q');

        $sales = Sale::with(['seller','customer'])
            ->when($q, fn($query) =>
                $query->whereHas('customer', fn($cq) => $cq->where('name','like',"%{$q}%"))
                      ->orWhereHas('seller', fn($sq) => $sq->where('name','like',"%{$q}%"))
            )
            ->orderByDesc('issued_at')
            ->paginate(10)
            ->withQueryString();

        return view('sales.index', compact('sales','q'));
    }

    public function create()
    {
        return view('sales.create', [
            'sellers'   => Seller::where('status',1)->orderBy('name')->get(),
            'customers' => Customer::where('status',1)->orderBy('name')->get(),
            'products'  => Product::where('status',1)->orderBy('name')->get(),
            'default_issued_at' => now()->format('Y-m-d\TH:i'),
        ]);
    }

    public function store(SaleRequest $request)
    {
        $data  = $request->validated();
        $items = $data['items'];
        $subtotal = 0;
        $discountTotal = 0;

        $productSnapshots = Product::whereIn('id', collect($items)->pluck('product_id'))->get()->keyBy('id');

        foreach ($items as $it) {
            $prod = $productSnapshots[$it['product_id']] ?? null;
            if (!$prod) abort(422, 'Producto inválido');

            if ($prod->stock < $it['quantity']) {
                return back()->withErrors(["items" => "Stock insuficiente para {$prod->name}. Disponible: {$prod->stock}"])
                             ->withInput();
            }

            $lineSubtotal = ($it['quantity'] * $it['unit_price']) - ($it['discount'] ?? 0);
            $subtotal += $lineSubtotal;
            $discountTotal += ($it['discount'] ?? 0);
        }
        $tax = round($subtotal * 0.18, 2);
        $total = round($subtotal + $tax, 2);

        DB::transaction(function () use ($data, $items, $subtotal, $discountTotal, $tax, $total) {
            $sale = Sale::create([
                'seller_id'      => $data['seller_id'],
                'customer_id'    => $data['customer_id'],
                'issued_at'      => $data['issued_at'],
                'subtotal'       => $subtotal,
                'discount_total' => $discountTotal,
                'tax'            => $tax,
                'total'          => $total,
                'payment_method' => $data['payment_method'] ?? null,
                'status'         => 'emitida',
                'notes'          => $data['notes'] ?? null,
            ]);

            foreach ($items as $it) {
                $lineSubtotal = ($it['quantity'] * $it['unit_price']) - ($it['discount'] ?? 0);

                SaleItem::create([
                    'sale_id'     => $sale->id,
                    'product_id'  => $it['product_id'],
                    'quantity'    => $it['quantity'],
                    'unit_price'  => $it['unit_price'],
                    'discount'    => $it['discount'] ?? 0,
                    'subtotal'    => $lineSubtotal,
                ]);

                Product::where('id', $it['product_id'])->decrement('stock', (int) $it['quantity']);
            }
        });

        return redirect()->route('sales.index')->with('success', 'Venta registrada correctamente.');
    }

    public function destroy(Sale $sale)
    {
        if ($sale->status === 'anulada') {
            return back()->with('success', 'La venta ya estaba anulada.');
        }

        DB::transaction(function () use ($sale) {
            foreach ($sale->items as $it) {
                Product::where('id', $it->product_id)->increment('stock', (int) $it->quantity);
            }
            $sale->update(['status' => 'anulada']);
        });

        return redirect()->route('sales.index')->with('success', 'Venta anulada y stock repuesto.');
    }

    public function void(Sale $sale) { return $this->destroy($sale); }
}
