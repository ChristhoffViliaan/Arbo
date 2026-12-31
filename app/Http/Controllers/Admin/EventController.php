<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EditingHistory;
use App\Models\Event;
use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class EventController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->query('search', '');

        $events = Event::query()
            ->with('products:id,name')
            ->where(function ($query) use ($search): void {
                $query->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('status', 'like', "%{$search}%");
            })
            ->orderByDesc('starts_at')
            ->paginate(10)
            ->withQueryString();

        return view('admin.events.index', compact('events', 'search'));
    }

    public function create(): View
    {
        return view('admin.events.form', ['products' => $this->products()]);
    }

    public function store(Request $request): RedirectResponse
    {
        [$data, $productIds] = $this->validatedData($request);

        DB::transaction(function () use ($data, $productIds): void {
            $event = Event::query()->create($data);
            $event->products()->sync($productIds);

            if ($productIds !== []) {
                EditingHistory::query()->create([
                    'user_id' => auth()->id(),
                    'actor_name' => auth()->user()->name ?: auth()->user()->username,
                    'action' => 'products_assigned',
                    'model_type' => Event::class,
                    'model_id' => $event->id,
                    'record_label' => $event->title,
                    'changes' => ['product_ids' => ['from' => [], 'to' => $productIds]],
                ]);
            }
        });

        return redirect()->route('admin.events.index')->with('status', 'Event created.');
    }

    public function edit(Event $event): View
    {
        $event->load('products:id,name');

        return view('admin.events.form', [
            'event' => $event,
            'products' => $this->products(),
        ]);
    }

    public function update(Request $request, Event $event): RedirectResponse
    {
        [$data, $productIds] = $this->validatedData($request);

        DB::transaction(function () use ($data, $productIds, $event): void {
            $before = $event->products()->pluck('products.id')->map(fn ($id): int => (int) $id)->sort()->values()->all();
            $event->update($data);
            $event->products()->sync($productIds);

            $after = $event->products()->pluck('products.id')->map(fn ($id): int => (int) $id)->sort()->values()->all();

            if ($before !== $after) {
                EditingHistory::query()->create([
                    'user_id' => auth()->id(),
                    'actor_name' => auth()->user()->name ?: auth()->user()->username,
                    'action' => 'products_assigned',
                    'model_type' => Event::class,
                    'model_id' => $event->id,
                    'record_label' => $event->title,
                    'changes' => ['product_ids' => ['from' => $before, 'to' => $after]],
                ]);
            }
        });

        return redirect()->route('admin.events.index')->with('status', 'Event updated.');
    }

    public function destroy(Event $event): RedirectResponse
    {
        $event->delete();

        return redirect()->route('admin.events.index')->with('status', 'Event deleted.');
    }

    /** @return Collection<int, Product> */
    private function products(): Collection
    {
        return Product::query()->orderBy('name')->get(['id', 'name']);
    }

    /** @return array{0: array<string, mixed>, 1: array<int, int>} */
    private function validatedData(Request $request): array
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:10000'],
            'discount_percentage' => ['required', 'numeric', 'between:0,100'],
            'starts_at' => ['required', 'date'],
            'ends_at' => ['required', 'date', 'after_or_equal:starts_at'],
            'status' => ['required', 'string', 'max:50'],
            'product_ids' => ['nullable', 'array'],
            'product_ids.*' => ['integer', 'distinct', 'exists:products,id'],
        ]);

        $productIds = array_values(array_unique(array_map('intval', $data['product_ids'] ?? [])));
        unset($data['product_ids']);

        return [$data, $productIds];
    }
}
