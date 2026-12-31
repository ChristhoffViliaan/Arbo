<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\SalesOrder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $payments = Payment::query()
            ->with('salesOrder:id,order_number,customer_name')
            ->where(function ($query) use ($search): void {
                $query->where('payment_method', 'like', '%' . $search . '%')
                    ->orWhere('reference', 'like', '%' . $search . '%')
                    ->orWhere('status', 'like', '%' . $search . '%')
                    ->orWhereHas('salesOrder', function ($orderQuery) use ($search): void {
                        $orderQuery->where('order_number', 'like', '%' . $search . '%')
                            ->orWhere('customer_name', 'like', '%' . $search . '%');
                    });
            })
            ->orderByDesc('payment_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.payments.index', compact('payments', 'search'));
    }

    public function create(): View
    {
        return view('admin.payments.form', ['salesOrders' => $this->salesOrders()]);
    }

    public function store(Request $request): RedirectResponse
    {
        Payment::create($this->validatedData($request));

        return redirect()
            ->route('admin.payments.index')
            ->with('status', 'Payment created.');
    }

    public function edit(Payment $payment): View
    {
        return view('admin.payments.form', [
            'payment' => $payment,
            'salesOrders' => $this->salesOrders(),
        ]);
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $payment->update($this->validatedData($request));

        return redirect()
            ->route('admin.payments.index')
            ->with('status', 'Payment updated.');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()
            ->route('admin.payments.index')
            ->with('status', 'Payment deleted.');
    }

    private function salesOrders(): Collection
    {
        return SalesOrder::query()
            ->orderByDesc('order_date')
            ->get(['id', 'order_number', 'customer_name']);
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'sales_order_id' => ['required', 'integer', 'exists:sales_orders,id'],
            'amount' => ['required', 'numeric', 'gt:0'],
            'payment_method' => ['required', 'string', 'max:255'],
            'payment_date' => ['required', 'date'],
            'reference' => ['nullable', 'string', 'max:255'],
            'status' => ['required', Rule::in(['pending', 'paid', 'rejected'])],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);
    }
}
