<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\SalesOrder;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class SalesOrderController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $salesOrders = SalesOrder::query()
            ->withCount(['payments', 'items'])
            ->where(function ($query) use ($search): void {
                $query->where('order_number', 'like', "%{$search}%")
                    ->orWhere('customer_name', 'like', "%{$search}%")
                    ->orWhere('customer_email', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            })
            ->orderByDesc('order_date')
            ->paginate(10)
            ->withQueryString();

        return view('admin.sales-orders.index', compact('salesOrders', 'search'));
    }

    public function create(): View
    {
        return view('admin.sales-orders.form', ['products' => $this->products()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatedData($request);

        DB::transaction(function () use ($data): void {
            $items = $data['items'];
            unset($data['items']);

            $salesOrder = SalesOrder::query()->create([
                ...$data,
                'total_amount' => 0,
            ]);

            $total = $this->replaceItems($salesOrder, $items);
            $salesOrder->update(['total_amount' => $total]);
        });

        return redirect()->route('admin.sales-orders.index')->with('status', 'Sales order created.');
    }

    public function edit(SalesOrder $salesOrder): View
    {
        $salesOrder->load(['items', 'payments:id,sales_order_id']);

        return view('admin.sales-orders.form', [
            'salesOrder' => $salesOrder,
            'products' => $this->products(),
        ]);
    }

    public function update(Request $request, SalesOrder $salesOrder): RedirectResponse
    {
        $data = $this->validatedData($request, $salesOrder);
        $items = $data['items'] ?? [];
        unset($data['items']);

        DB::transaction(function () use ($data, $items, $salesOrder): void {
            $lockedOrder = SalesOrder::query()->lockForUpdate()->findOrFail($salesOrder->id);

            if ($lockedOrder->payments()->exists()) {
                $currentItems = $lockedOrder->items()
                    ->orderBy('id')
                    ->get(['product_id', 'quantity', 'unit_price'])
                    ->map(fn ($item): array => [
                        'product_id' => (int) $item->product_id,
                        'quantity' => (int) $item->quantity,
                        'unit_price' => (int) $item->unit_price,
                    ])->all();

                $submittedItems = collect($items)->map(fn ($item): array => [
                    'product_id' => (int) $item['product_id'],
                    'quantity' => (int) $item['quantity'],
                    'unit_price' => (int) $item['unit_price'],
                ])->sortBy('product_id')->values()->all();

                $normalizedCurrent = collect($currentItems)->sortBy('product_id')->values()->all();

                if ($submittedItems !== $normalizedCurrent) {
                    throw ValidationException::withMessages([
                        'items' => 'Line items cannot be changed after a payment has been recorded.',
                    ]);
                }
            } else {
                if ($items === []) {
                    throw ValidationException::withMessages([
                        'items' => 'Add at least one product to the sales order.',
                    ]);
                }

                $total = $this->replaceItems($lockedOrder, $items);
                $data['total_amount'] = $total;
            }

            $lockedOrder->update($data);
        });

        return redirect()->route('admin.sales-orders.index')->with('status', 'Sales order updated.');
    }

    public function destroy(SalesOrder $salesOrder): RedirectResponse
    {
        $deleted = DB::transaction(function () use ($salesOrder): bool {
            $lockedOrder = SalesOrder::query()->lockForUpdate()->findOrFail($salesOrder->id);

            if ($lockedOrder->payments()->exists()) {
                return false;
            }

            $lockedOrder->delete();

            return true;
        });

        return redirect()->route('admin.sales-orders.index')->with(
            'status',
            $deleted
                ? 'Sales order deleted.'
                : 'This sales order has payment records and cannot be deleted.'
        );
    }

    /** @return array<int, Product> */
    private function products(): \Illuminate\Database\Eloquent\Collection
    {
        return Product::query()->orderBy('name')->get(['id', 'name', 'unit_price']);
    }

    /** @return array<string, mixed> */
    private function validatedData(Request $request, ?SalesOrder $salesOrder = null): array
    {
        return $request->validate([
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
            'order_number' => [
                'required',
                'string',
                'max:255',
                Rule::unique('sales_orders', 'order_number')->ignore($salesOrder?->id),
            ],
            'customer_name' => ['required', 'string', 'max:255'],
            'customer_email' => ['nullable', 'email', 'max:255'],
            'order_date' => ['required', 'date'],
            'status' => ['required', 'string', 'max:50'],
            'items' => $salesOrder !== null && $salesOrder->payments()->exists()
                ? ['sometimes', 'array', 'min:1']
                : ['required', 'array', 'min:1'],
            'items.*.product_id' => ['required', 'integer', 'distinct', 'exists:products,id'],
            'items.*.quantity' => ['required', 'integer', 'min:1', 'max:4294967295'],
            'items.*.unit_price' => ['required', 'integer', 'min:0', 'max:9223372036854775807'],
        ]);
    }

    /** @param array<int, array<string, mixed>> $items */
    private function replaceItems(SalesOrder $salesOrder, array $items): int
    {
        $salesOrder->items()->get()->each->delete();
        $total = 0;

        foreach ($items as $item) {
            $quantity = (int) $item['quantity'];
            $unitPrice = (int) $item['unit_price'];

            if ($unitPrice > 0 && $quantity > intdiv(PHP_INT_MAX, $unitPrice)) {
                throw ValidationException::withMessages([
                    'items' => 'A line-item total is too large to store safely.',
                ]);
            }

            $subtotal = $quantity * $unitPrice;

            if ($total > PHP_INT_MAX - $subtotal || $total + $subtotal > 999999999999) {
                throw ValidationException::withMessages([
                    'items' => 'The sales-order total exceeds the supported maximum.',
                ]);
            }

            $salesOrder->items()->create([
                'product_id' => $item['product_id'],
                'quantity' => $quantity,
                'unit_price' => $unitPrice,
                'subtotal' => $subtotal,
            ]);

            $total += $subtotal;
        }

        return $total;
    }
}
