@extends('Backend.Layouts.master')
@section('title', 'Service Details')
@section('master-content')

<div class="w-full px-6 py-8">
    <!-- Header -->
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-sky-600">Service Details</p>
            <h1 class="mt-2 text-3xl font-extrabold text-slate-900">{{ $service->service_name }}</h1>
            <p class="mt-2 text-sm text-slate-500">Manage all details for this service</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('admin.services') }}" class="inline-flex items-center rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                Back to Services
            </a>
            <a href="{{ route('admin.services.details.create', $service->id) }} " class="inline-flex items-center rounded-lg bg-sky-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-sky-700">
                + Add Detail
            </a>
        </div>
    </div>

    <!-- Success Message -->
    @if (session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    <!-- Error Message -->
    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700">
            <p class="font-semibold">Please check the form fields and try again.</p>
            <ul class="mt-2 list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Details Table -->
    <div class="rounded-[2rem] border border-slate-200 bg-white shadow-sm overflow-hidden">
        @if ($details->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-50">
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">ID</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Page Title</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Content Heading</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Created At</th>
                            <th class="px-6 py-4 text-left text-sm font-semibold text-slate-900">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($details as $detail)
                            <tr class="border-b border-slate-200 transition hover:bg-slate-50">
                                <td class="px-6 py-4 text-sm text-slate-600">{{ $detail->id }}</td>
                                <td class="px-6 py-4">
                                    <div class="text-sm font-medium text-slate-900">{{ $detail->page_title }}</div>
                                    @if ($detail->image)
                                        <div class="mt-2 flex items-center gap-2">
                                            <img src="{{ \App\Support\Media::url($detail->image) }}" alt="{{ $detail->page_title }}" class="h-10 w-10 rounded object-cover">
                                        </div>
                                    @endif
                                </td>
                                <td class="px-6 py-4">
                                    <div class="max-w-xs">
                                        <p class="truncate text-sm text-slate-600">{{ $detail->content_heading }}</p>
                                    </div>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold {{ $detail->status === 'enable' ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                        {{ $detail->status === 'enable' ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-slate-600">
                                    {{ $detail->created_at->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    <div class="flex gap-2">
                                        <a href="{{ route('admin.service-details.edit', $detail->id) }}" class="inline-flex items-center rounded-lg border border-sky-200 px-3 py-1.5 text-xs font-semibold text-sky-600 transition hover:bg-sky-50">
                                            Edit
                                        </a>
                                        <form method="POST" action="{{ route('admin.service-details.destroy', $detail->id) }}" style="display: inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-600 transition hover:bg-rose-50" onclick="return confirm('Are you sure you want to delete this detail?');">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center">
                                    <div class="flex flex-col items-center justify-center">
                                        <svg class="mb-4 h-12 w-12 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                        </svg>
                                        <p class="text-sm font-semibold text-slate-600">No service details yet</p>
                                        <p class="mt-1 text-xs text-slate-500">Create your first service detail to get started.</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        @else
            <div class="px-6 py-12 text-center">
                <div class="flex flex-col items-center justify-center">
                    <svg class="mb-4 h-16 w-16 text-slate-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    <p class="mt-4 text-lg font-semibold text-slate-900">No Service Details Found</p>
                    <p class="mt-2 text-sm text-slate-600">There are currently no service details for {{ $service->service_name }}.</p>
                    <a href="{{ route('admin.services.details.create', $service->id) }}" class="mt-6 inline-flex items-center rounded-lg bg-sky-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-sky-700">
                        Create First Detail
                    </a>
                </div>
            </div>
        @endif
    </div>
</div>

@endsection
