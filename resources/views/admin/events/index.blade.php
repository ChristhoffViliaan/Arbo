@extends('admin.layout')

@section('title', 'Events')
@section('heading', 'Events')

@section('content')
    <section class="space-y-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('admin.events.index') }}" class="flex w-full max-w-xl gap-2">
                <input type="search" name="search" value="{{ $search }}" placeholder="Search events by title, details or status..." class="min-w-0 flex-1 rounded-xl border border-[#d6d7ce] bg-white px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                <button class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white">Search</button>
                @if ($search !== '')<a href="{{ route('admin.events.index') }}" class="rounded-xl border border-[#d6d7ce] px-4 py-3 font-semibold">Clear</a>@endif
            </form>
            <a href="{{ route('admin.events.create') }}" class="shrink-0 rounded-xl bg-[#49a32d] px-5 py-3 text-center font-bold text-white">Add event</a>
        </div>
        @if (session('status'))<p class="rounded-xl bg-[#eaf2e6] p-4 text-sm font-semibold text-[#347a24]">{{ session('status') }}</p>@endif
        <div class="overflow-x-auto rounded-2xl border border-[#e1e1d8] bg-white shadow-sm">
            <table class="w-full min-w-[900px] text-left text-sm">
                <thead class="bg-[#f7f7f2] text-xs uppercase tracking-wide text-[#777972]"><tr><th class="px-5 py-4">Event</th><th class="px-5 py-4">Discount</th><th class="px-5 py-4">Starts</th><th class="px-5 py-4">Ends</th><th class="px-5 py-4">Products</th><th class="px-5 py-4">Status</th><th class="px-5 py-4 text-right">Actions</th></tr></thead>
                <tbody class="divide-y divide-[#eeeeea]">
                    @forelse ($events as $event)
                        <tr><td class="px-5 py-4"><p class="font-semibold">{{ $event->title }}</p><p class="mt-1 max-w-md text-[#777972]">{{ $event->description }}</p></td><td class="px-5 py-4">{{ $event->discount_percentage }}%</td><td class="px-5 py-4">{{ $event->starts_at->format('M j, Y') }}</td><td class="px-5 py-4">{{ $event->ends_at->format('M j, Y') }}</td><td class="px-5 py-4">{{ $event->products->pluck('name')->join(', ') ?: 'No products assigned' }}</td><td class="px-5 py-4">{{ $event->status }}</td><td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.events.edit', $event) }}" class="rounded-lg border border-[#d6d7ce] px-3 py-2 font-semibold">Edit</a><form method="POST" action="{{ route('admin.events.destroy', $event) }}" onsubmit="return confirm('Delete this event?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-200 px-3 py-2 font-semibold text-red-700">Delete</button></form></div></td></tr>
                    @empty
                        <tr><td colspan="7" class="px-5 py-10 text-center text-[#777972]">{{ $search !== '' ? 'No events matched your search.' : 'No events have been added yet.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pt-4">{{ $events->links() }}</div>
    </section>
@endsection
