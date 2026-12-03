@extends('admin.layout')
@section('title', 'Company values')
@section('heading', 'Company values')
@section('content')
    <section class="space-y-5">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <form method="GET" action="{{ route('admin.company-values.index') }}" class="flex w-full max-w-xl gap-2">
                <input type="search" name="search" value="{{ $search }}" placeholder="Search values by title, description or icon..." class="min-w-0 flex-1 rounded-xl border border-[#d6d7ce] bg-white px-4 py-3 outline-none focus:border-[#49a32d] focus:ring-4 focus:ring-[#49a32d]/10">
                <button class="rounded-xl bg-[#17251b] px-5 py-3 font-bold text-white">Search</button>
                @if ($search !== '')
                    <a href="{{ route('admin.company-values.index') }}" class="rounded-xl border border-[#d6d7ce] px-4 py-3 font-semibold">Clear</a>
                @endif
            </form>
            <a href="{{ route('admin.company-values.create') }}" class="shrink-0 rounded-xl bg-[#49a32d] px-5 py-3 text-center font-bold text-white">Add company value</a></div>
        @if (session('status'))<p class="rounded-xl bg-[#eaf2e6] p-4 text-sm font-semibold text-[#347a24]">{{ session('status') }}</p>@endif
        <div class="overflow-x-auto rounded-2xl border border-[#e1e1d8] bg-white shadow-sm"><table class="w-full min-w-[700px] text-left text-sm"><thead class="bg-[#f7f7f2] text-xs uppercase tracking-wide text-[#777972]"><tr><th class="px-5 py-4">Icon</th><th class="px-5 py-4">Title</th><th class="px-5 py-4">Description</th><th class="px-5 py-4 text-right">Actions</th></tr></thead><tbody class="divide-y divide-[#eeeeea]">
            @forelse ($companyValues as $companyValue)<tr><td class="px-5 py-4"><div class="flex h-12 w-12 items-center justify-center rounded-xl bg-[#eaf2e6] text-[#347a24]">@if ($companyValue->iconImageUrl())<img src="{{ $companyValue->iconImageUrl() }}" alt="" class="object-contain" style="width:32px;height:32px;max-width:32px;max-height:32px;">@else<span class="text-xs font-bold uppercase">{{ $companyValue->icon ?? 'Value' }}</span>@endif</div></td><td class="px-5 py-4 font-semibold">{{ $companyValue->title }}</td><td class="max-w-md px-5 py-4 text-[#777972]">{{ $companyValue->description }}</td><td class="px-5 py-4"><div class="flex justify-end gap-2"><a href="{{ route('admin.company-values.edit', $companyValue) }}" class="rounded-lg border border-[#d6d7ce] px-3 py-2 font-semibold">Edit</a><form method="POST" action="{{ route('admin.company-values.destroy', $companyValue) }}" onsubmit="return confirm('Delete this company value?')">@csrf @method('DELETE')<button class="rounded-lg border border-red-200 px-3 py-2 font-semibold text-red-700">Delete</button></form></div></td></tr>
            @empty<tr><td colspan="4" class="px-5 py-10 text-center text-[#777972]">{{ $search !== '' ? 'No company values matched your search.' : 'No company values have been added yet.' }}</td></tr>@endforelse
        </tbody></table></div>
        <div class="pt-4">
            {{ $companyValues->links() }}
        </div>
    </section>
@endsection
