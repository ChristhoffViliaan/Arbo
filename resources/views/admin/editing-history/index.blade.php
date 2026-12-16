@extends('admin.layout')

@section('title', 'Editing history')
@section('heading', 'Editing history')

@section('content')
    <section class="space-y-5">
        <p class="rounded-xl border border-[#e1e1d8] bg-white p-4 text-sm text-[#777972]">This activity log is read-only. History entries cannot be edited or deleted from the admin panel.</p>
        <form method="GET" action="{{ route('admin.editing-history.index') }}" class="flex w-full max-w-xl gap-2">
            <input type="search" name="search" value="{{ $search }}" placeholder="Search by actor, action, record type or label..." class="min-w-0 flex-1 rounded-xl border border-[#d6d7ce] bg-white px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
            <button class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white">Search</button>
            @if ($search !== '')<a href="{{ route('admin.editing-history.index') }}" class="rounded-xl border border-[#d6d7ce] px-4 py-3 font-semibold">Clear</a>@endif
        </form>
        <div class="overflow-x-auto rounded-2xl border border-[#e1e1d8] bg-white shadow-sm">
            <table class="w-full min-w-[1050px] text-left text-sm">
                <thead class="bg-[#f7f7f2] text-xs uppercase tracking-wide text-[#777972]"><tr><th class="px-5 py-4">When</th><th class="px-5 py-4">Actor</th><th class="px-5 py-4">Action</th><th class="px-5 py-4">Record</th><th class="px-5 py-4">Changes</th></tr></thead>
                <tbody class="divide-y divide-[#eeeeea]">
                    @forelse ($editingHistories as $history)
                        <tr>
                            <td class="whitespace-nowrap px-5 py-4">{{ $history->created_at?->format('M j, Y H:i') }}</td>
                            <td class="px-5 py-4"><p>{{ $history->actor_name }}</p><p class="mt-1 text-xs text-[#777972]">{{ $history->user?->username ? 'Account: ' . $history->user->username : 'No linked account' }}</p></td>
                            <td class="px-5 py-4">{{ $history->action }}</td>
                            <td class="px-5 py-4"><p class="font-semibold">{{ $history->record_label ?: class_basename($history->model_type) }}</p><p class="mt-1 text-xs text-[#777972]">{{ $history->model_type }}{{ $history->model_id ? ' #' . $history->model_id : '' }}</p></td>
                            <td class="max-w-xl px-5 py-4"><pre class="whitespace-pre-wrap break-words text-xs text-[#777972]">{{ json_encode($history->changes, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) }}</pre></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-5 py-10 text-center text-[#777972]">{{ $search !== '' ? 'No history entries matched your search.' : 'No editing history has been recorded yet.' }}</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="pt-4">{{ $editingHistories->links() }}</div>
    </section>
@endsection
