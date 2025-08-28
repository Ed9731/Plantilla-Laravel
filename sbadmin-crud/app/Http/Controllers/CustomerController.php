<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(){ $this->middleware('auth'); }

    public function index()
    {
        $q = request('q');
        $customers = Customer::query()
            ->when($q, fn($query) =>
                $query->where(fn($s) =>
                    $s->where('name','like',"%{$q}%")
                      ->orWhere('document','like',"%{$q}%")
                      ->orWhere('email','like',"%{$q}%")
                      ->orWhere('phone','like',"%{$q}%")
                )
            )
            ->orderBy('name')
            ->paginate(10)->withQueryString();

        return view('customers.index', compact('customers','q'));
    }

    public function create()
    {
        $customer = new Customer;
        return view('customers.create', compact('customer'));
    }

    public function store(CustomerRequest $request)
    {
        Customer::create($request->validated());
        return redirect()->route('customers.index')->with('success','Cliente creado correctamente.');
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(CustomerRequest $request, Customer $customer)
    {
        $customer->update($request->validated());
        return redirect()->route('customers.index')->with('success','Cliente actualizado correctamente.');
    }

    public function destroy(Customer $customer)
    {
        $customer->delete();
        return redirect()->route('customers.index')->with('success','Cliente eliminado correctamente.');
    }
}
