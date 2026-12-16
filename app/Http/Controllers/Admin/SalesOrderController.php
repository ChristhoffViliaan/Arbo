<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SalesOrder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SalesOrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $salesOrders = SalesOrder::query()
            ->withCount('payments')
            ->where(function ($query) use ($search): void {
                $query->where('order_number', 'like', '%' . $search . '%')
                    ->orWhere('customer_name', 'like', '%' . $search . '%')
                    ->orWhere('customer_email', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%');
            })
            ->orderByDesc('order_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.sales-orders.index', compact('salesOrders', 'search'));
    }

    public function create(): View
    {
        return view('admin.sales-orders.form');
    }

    public function store(Request $request): RedirectResponse
    {
        SalesOrder::create($this->validatedData($request));

        return redirect()
            ->route('admin.sales-orders.index')
            ->with('status', 'Sales order created.');
    }

    public function edit(SalesOrder $salesOrder): View
    {
        return view('admin.sales-orders.form', compact('salesOrder'));
    }

    public function update(Request $request, SalesOrder $salesOrder): RedirectResponse
    {
        $salesOrder->update($this->validatedData($request, $salesOrder));

        return redirect()
            ->route('admin.sales-orders.index')
            ->with('status', 'Sales order updated.');
    }

    public function destroy(SalesOrder $salesOrder): RedirectResponse
    {
        $salesOrder->delete();

        return redirect()
            ->route('admin.sales-orders.index')
            ->with('status', 'Sales order deleted.');
    }

    private function validatedData(Request $request, ?SalesOrder $salesOrder = null): array
    {
        return $request->validate([
            'order_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sales_orders', 'order_number')->ignore($salesOrder?->id),
            ],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'product_description' => ['required', 'string', 'max:10000'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'total_amount' => ['required', 'numeric', 'min:0'],
            'order_date' => ['required', 'date'],
            'status' => ['required', 'string', 'max:50'],
        ]);
    }
}
