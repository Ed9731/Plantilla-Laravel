<?php

namespace App\Http\Controllers;

use App\Http\Requests\SellerRequest;
use App\Models\Seller;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $q = request('q');

        $sellers = Seller::query()
            ->when($q, function ($query) use ($q) {
                $query->where(function ($s) use ($q) {
                    $s->where('name', 'like', "%{$q}%")
                      ->orWhere('document', 'like', "%{$q}%")
                      ->orWhere('email', 'like', "%{$q}%");
                });
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('sellers.index', compact('sellers','q'));
    }

    public function create()
    {
        $seller = new Seller;
        return view('sellers.create', compact('seller'));
    }

    public function store(SellerRequest $request)
    {
        Seller::create($request->validated());
        return redirect()->route('sellers.index')->with('success', 'Vendedor creado correctamente.');
    }

    public function edit(Seller $seller)
    {
        return view('sellers.edit', compact('seller'));
    }

    public function update(SellerRequest $request, Seller $seller)
    {
        $seller->update($request->validated());
        return redirect()->route('sellers.index')->with('success', 'Vendedor actualizado correctamente.');
    }

    public function destroy(Seller $seller)
    {
        $seller->delete();
        return redirect()->route('sellers.index')->with('success', 'Vendedor eliminado correctamente.');
    }
}
