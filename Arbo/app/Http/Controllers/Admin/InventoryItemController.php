<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\InventoryItem;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class InventoryItemController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $inventoryItems = InventoryItem::query()
            ->where(function ($query) use ($search): void {
                $query->where('name', 'like', '%' . $search . '%')
                    ->orWhere('category', 'like', '%' . $search . '%')
                    ->orWhere('location', 'like', '%' . $search . '%');
            })
            ->orderBy('name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.inventory-items.index', compact('inventoryItems', 'search'));
    }

    public function create(): View
    {
        return view('admin.inventory-items.form');
    }

    public function store(Request $request): RedirectResponse
    {
        InventoryItem::create($this->validatedData($request));

        return redirect()
            ->route('admin.inventory-items.index')
            ->with('status', 'Inventory item created.');
    }

    public function edit(InventoryItem $inventoryItem): View
    {
        return view('admin.inventory-items.form', compact('inventoryItem'));
    }

    public function update(Request $request, InventoryItem $inventoryItem): RedirectResponse
    {
        $inventoryItem->update($this->validatedData($request));

        return redirect()
            ->route('admin.inventory-items.index')
            ->with('status', 'Inventory item updated.');
    }

    public function destroy(InventoryItem $inventoryItem): RedirectResponse
    {
        $inventoryItem->delete();

        return redirect()
            ->route('admin.inventory-items.index')
            ->with('status', 'Inventory item deleted.');
    }

    private function validatedData(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'category' => ['required', 'string', 'max:255'],
            'quantity' => ['required', 'numeric', 'min:0'],
            'unit' => ['required', 'string', 'max:30'],
            'minimum_stock' => ['required', 'numeric', 'min:0'],
            'location' => ['nullable', 'string', 'max:255'],
            'notes' => ['nullable', 'string', 'max:10000'],
        ]);
    }
}
