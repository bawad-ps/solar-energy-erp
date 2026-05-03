<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CustomerController extends Controller
{
    public function index(Request $request): View
    {
        $query = Customer::withCount('projects')
            ->withSum(['invoices as total_revenue' => fn ($q) => $q->where('status', 'paid')], 'total_amount');

        if ($request->filled('search')) {
            $query->search($request->search);
        }

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $customers = $query->latest()->paginate(15)->withQueryString();

        return view('customers.index', compact('customers'));
    }

    public function create(): View
    {
        return view('customers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => 'required|email|unique:customers,email',
            'phone'   => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'type'    => 'required|in:residential,commercial,industrial',
            'notes'   => 'nullable|string|max:2000',
        ]);

        $customer = Customer::create($validated);

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', "Customer {$customer->name} created successfully.");
    }

    public function show(Customer $customer): View
    {
        $customer->loadCount('projects');
        $customer->load([
            'projects' => fn ($q) => $q->latest()->take(5),
            'invoices' => fn ($q) => $q->latest()->take(5),
        ]);

        return view('customers.show', compact('customer'));
    }

    public function edit(Customer $customer): View
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(Request $request, Customer $customer): RedirectResponse
    {
        $validated = $request->validate([
            'name'    => 'required|string|max:255',
            'email'   => "required|email|unique:customers,email,{$customer->id}",
            'phone'   => 'nullable|string|max:30',
            'address' => 'nullable|string|max:500',
            'type'    => 'required|in:residential,commercial,industrial',
            'notes'   => 'nullable|string|max:2000',
        ]);

        $customer->update($validated);

        return redirect()
            ->route('customers.show', $customer)
            ->with('success', 'Customer updated successfully.');
    }

    public function destroy(Customer $customer): RedirectResponse
    {
        $customer->delete();

        return redirect()
            ->route('customers.index')
            ->with('success', 'Customer removed.');
    }
}
