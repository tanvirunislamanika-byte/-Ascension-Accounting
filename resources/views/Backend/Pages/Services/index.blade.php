@extends('Backend.Layouts.master')
@section('title', 'Services')
@section('master-content')
@php
    use Illuminate\Support\Str;

    $totalServices = $services->count();
@endphp

<div class="px-4 py-6 sm:px-6 lg:px-8">
    <div class="mb-6 flex justify-end">
        <a href="{{ route('admin.services.create') }}" class="inline-flex items-center gap-2 rounded-full bg-slate-900 px-5 py-3 text-sm font-bold text-white transition hover:-translate-y-0.5 hover:bg-emerald-600">
            <i class="fa-solid fa-plus"></i>
            Add New Service
        </a>
    </div>

    <div class="rounded-[28px] border border-slate-200 bg-white p-5 shadow-lg shadow-slate-200/60 sm:p-6">
        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div>
                <h2 class="text-xl font-bold text-slate-900">Service list</h2>
                <p class="mt-1 text-sm text-slate-500">Search, filter, and take action from one screen.</p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row">
                <label class="relative block">
                    <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 text-slate-400">
                        <i class="fa-solid fa-magnifying-glass"></i>
                    </span>
                    <input
                        id="serviceSearch"
                        type="text"
                        placeholder="Search by service name"
                        class="w-full rounded-2xl border border-slate-200 bg-slate-50 py-3 pl-11 pr-4 text-sm text-slate-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10 sm:w-72"
                    >
                </label>

                <select
                    id="serviceStatusFilter"
                    class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm font-medium text-slate-700 outline-none transition focus:border-emerald-500 focus:bg-white focus:ring-4 focus:ring-emerald-500/10"
                >
                    <option value="all">All Status</option>
                    <option value="enable">Enabled</option>
                    <option value="disable">Disabled</option>
                </select>
            </div>
        </div>

        <div class="mt-4 flex items-center justify-between gap-3 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-600">
            <p><span id="serviceVisibleCount" class="font-bold text-slate-900">{{ $totalServices }}</span> services visible</p>
            <button
                type="button"
                id="serviceFilterReset"
                class="inline-flex items-center gap-2 rounded-full border border-slate-200 bg-white px-4 py-2 font-semibold text-slate-600 transition hover:border-slate-300 hover:bg-slate-100 hover:text-slate-900"
            >
                <i class="fa-solid fa-rotate-left text-xs"></i>
                Reset
            </button>
        </div>

        @if($services->isEmpty())
            <div class="mt-6 rounded-[24px] border border-dashed border-slate-300 bg-slate-50 px-6 py-16 text-center">
                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-slate-200 text-slate-500">
                    <i class="fa-solid fa-layer-group text-2xl"></i>
                </div>
                <h3 class="mt-5 text-xl font-bold text-slate-900">No services found</h3>
                <p class="mt-2 text-sm leading-7 text-slate-500">Start by creating your first service so it appears here for quick management.</p>
                <a href="{{ route('admin.services.create') }}" class="mt-6 inline-flex items-center gap-2 rounded-full bg-slate-900 px-5 py-3 text-sm font-bold text-white transition hover:bg-slate-800">
                    <i class="fa-solid fa-plus"></i>
                    Create Service
                </a>
            </div>
        @else
            <div class="mt-6 hidden overflow-hidden rounded-[24px] border border-slate-200 xl:block">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200">
                        <thead class="bg-slate-50">
                            <tr class="text-left text-xs font-bold uppercase tracking-[0.18em] text-slate-500">
                                <th class="px-6 py-4">Service</th>
                                <th class="px-6 py-4">Description</th>
                                <th class="px-6 py-4">Link</th>
                                <th class="px-6 py-4">Status</th>
                                <th class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200 bg-white">
                            @foreach($services as $service)
                                <tr
                                    class="service-row transition hover:bg-slate-50/80"
                                    data-name="{{ Str::lower($service->service_name) }}"
                                    data-status="{{ $service->status === 'enable' ? 'enable' : 'disable' }}"
                                >
                                    <td class="px-6 py-5">
                                        <div class="flex items-center gap-4">
                                            <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                                                @if($service->logo)
                                                    <img src="{{ \App\Support\Media::url($service->logo) }}" alt="{{ $service->service_name }} logo" class="h-full w-full object-cover">
                                                @else
                                                    <span class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">No Logo</span>
                                                @endif
                                            </div>

                                            <div class="min-w-0">
                                                <p class="text-base font-bold text-slate-900">{{ $service->service_name }}</p>
                                                <p class="mt-1 text-sm text-slate-500">ID: #{{ $service->id }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-6 py-5 text-sm leading-7 text-slate-600">
                                        {{ Str::limit(strip_tags($service->description), 120) ?: 'No description added yet.' }}
                                    </td>
                                    <td class="px-6 py-5">
                                        @if($service->link)
                                            <a href="{{ $service->link }}" target="_blank" class="inline-flex max-w-xs items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-semibold text-sky-700 transition hover:border-sky-200 hover:bg-sky-50">
                                                <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                                                <span class="truncate">{{ Str::limit($service->link, 38) }}</span>
                                            </a>
                                        @else
                                            <span class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">No Link</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5">
                                        @if($service->status === 'enable')
                                            <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-2 text-sm font-bold text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                                <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                                                Enabled
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-2 rounded-full bg-rose-50 px-3 py-2 text-sm font-bold text-rose-700 ring-1 ring-inset ring-rose-200">
                                                <span class="h-2.5 w-2.5 rounded-full bg-rose-500"></span>
                                                Disabled
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-5">
                                        <div class="flex items-center justify-end gap-2">
                                            <a
                                                href="{{ route('admin.services.details', $service->id) }}"
                                                class="inline-flex items-center gap-2 rounded-full border border-sky-200 bg-sky-50 px-4 py-2 text-sm font-bold text-sky-700 transition hover:bg-sky-100"
                                            >
                                                <i class="fa-solid fa-eye text-xs"></i>
                                                Details
                                            </a>
                                            <a
                                                href="{{ route('admin.services.edit', $service->id) }}"
                                                class="inline-flex items-center gap-2 rounded-full border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm font-bold text-indigo-700 transition hover:bg-indigo-100"
                                            >
                                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                                                Edit
                                            </a>
                                            <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this service?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-bold text-rose-700 transition hover:bg-rose-100">
                                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                                    Delete
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <div id="serviceCards" class="mt-6 grid grid-cols-1 gap-4 xl:hidden">
                @foreach($services as $service)
                    <article
                        class="service-card rounded-[24px] border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md"
                        data-name="{{ Str::lower($service->service_name) }}"
                        data-status="{{ $service->status === 'enable' ? 'enable' : 'disable' }}"
                    >
                        <div class="flex items-start gap-4">
                            <div class="flex h-16 w-16 shrink-0 items-center justify-center overflow-hidden rounded-2xl border border-slate-200 bg-slate-50">
                                @if($service->logo)
                                    <img src="{{ \App\Support\Media::url($service->logo) }}" alt="{{ $service->service_name }} logo" class="h-full w-full object-cover">
                                @else
                                    <span class="text-[10px] font-semibold uppercase tracking-[0.18em] text-slate-400">No Logo</span>
                                @endif
                            </div>

                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-3">
                                    <h3 class="text-lg font-bold text-slate-900">{{ $service->service_name }}</h3>
                                    @if($service->status === 'enable')
                                        <span class="inline-flex items-center gap-2 rounded-full bg-emerald-50 px-3 py-1 text-xs font-bold uppercase tracking-[0.14em] text-emerald-700 ring-1 ring-inset ring-emerald-200">
                                            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
                                            Enabled
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-2 rounded-full bg-rose-50 px-3 py-1 text-xs font-bold uppercase tracking-[0.14em] text-rose-700 ring-1 ring-inset ring-rose-200">
                                            <span class="h-2 w-2 rounded-full bg-rose-500"></span>
                                            Disabled
                                        </span>
                                    @endif
                                </div>

                                <p class="mt-2 text-sm text-slate-500">Service ID: #{{ $service->id }}</p>
                                <p class="mt-3 text-sm leading-7 text-slate-600">
                                    {{ Str::limit(strip_tags($service->description), 140) ?: 'No description added yet.' }}
                                </p>

                                <div class="mt-4">
                                    @if($service->link)
                                        <a href="{{ $service->link }}" target="_blank" class="inline-flex max-w-full items-center gap-2 rounded-full border border-slate-200 bg-slate-50 px-4 py-2 text-sm font-semibold text-sky-700 transition hover:border-sky-200 hover:bg-sky-50">
                                            <i class="fa-solid fa-arrow-up-right-from-square text-xs"></i>
                                            <span class="truncate">{{ Str::limit($service->link, 34) }}</span>
                                        </a>
                                    @else
                                        <span class="inline-flex rounded-full border border-slate-200 bg-slate-50 px-3 py-2 text-xs font-semibold uppercase tracking-[0.18em] text-slate-400">No Link</span>
                                    @endif
                                </div>
                            </div>
                        </div>

                        <div class="mt-5 flex flex-wrap gap-2">
                            <a
                                href="{{ route('admin.services.edit', $service->id) }}"
                                class="inline-flex items-center gap-2 rounded-full border border-sky-200 bg-sky-50 px-4 py-2 text-sm font-bold text-sky-700 transition hover:bg-sky-100"
                            >
                                <i class="fa-solid fa-eye text-xs"></i>
                                Details
                            </a>
                            <a
                                href="{{ route('admin.services.edit', $service->id) }}"
                                class="inline-flex items-center gap-2 rounded-full border border-indigo-200 bg-indigo-50 px-4 py-2 text-sm font-bold text-indigo-700 transition hover:bg-indigo-100"
                            >
                                <i class="fa-solid fa-pen-to-square text-xs"></i>
                                Edit
                            </a>
                            <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this service?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-rose-200 bg-rose-50 px-4 py-2 text-sm font-bold text-rose-700 transition hover:bg-rose-100">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                    Delete
                                </button>
                            </form>
                        </div>
                    </article>
                @endforeach
            </div>

            <div id="serviceEmptyState" class="mt-6 hidden rounded-[24px] border border-dashed border-slate-300 bg-slate-50 px-6 py-14 text-center">
                <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-white text-slate-400 shadow-sm">
                    <i class="fa-solid fa-magnifying-glass text-xl"></i>
                </div>
                <h3 class="mt-4 text-lg font-bold text-slate-900">No matching services</h3>
                <p class="mt-2 text-sm text-slate-500">Try a different keyword or change the status filter.</p>
            </div>
        @endif
    </div>
</div>
@endsection

@push('script')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchInput = document.getElementById('serviceSearch');
        const statusFilter = document.getElementById('serviceStatusFilter');
        const resetButton = document.getElementById('serviceFilterReset');
        const visibleCount = document.getElementById('serviceVisibleCount');
        const emptyState = document.getElementById('serviceEmptyState');
        const items = Array.from(document.querySelectorAll('.service-row, .service-card'));

        if (!searchInput || !statusFilter || !resetButton || !visibleCount || !items.length) {
            return;
        }

        const applyFilters = () => {
            const query = searchInput.value.trim().toLowerCase();
            const status = statusFilter.value;
            let visibleItems = 0;

            items.forEach((item) => {
                const itemName = item.dataset.name || '';
                const itemStatus = item.dataset.status || '';
                const matchesQuery = itemName.includes(query);
                const matchesStatus = status === 'all' || itemStatus === status;
                const shouldShow = matchesQuery && matchesStatus;

                item.style.display = shouldShow ? '' : 'none';

                if (shouldShow) {
                    visibleItems += 1;
                }
            });

            visibleCount.textContent = visibleItems;

            if (emptyState) {
                emptyState.classList.toggle('hidden', visibleItems > 0);
            }
        };

        searchInput.addEventListener('input', applyFilters);
        statusFilter.addEventListener('change', applyFilters);
        resetButton.addEventListener('click', function () {
            searchInput.value = '';
            statusFilter.value = 'all';
            applyFilters();
        });
    });
</script>
@endpush
