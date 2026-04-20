
@extends('Backend.Layouts.master')
@section('title', 'Dashboard')
@section('master-content')

    <div class="px-6 w-full">
        <div class="w-full bg-white rounded-2xl shadow-2xl overflow-hidden p-6 md:p-10">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6">
                <div>
                    <h2 class="text-3xl font-bold text-gray-800">Consultation Services</h2>
                    <p class="text-gray-500">Manage consultation service cards.</p>
                </div>
                <a href="{{ route('admin.consultation.services.create') }}"
                   class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white shadow-md transition hover:bg-indigo-700">
                    Create Service
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Image</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Title</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Description</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Link</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Status</th>
                            <th class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-gray-600">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white">
                        @forelse($consultationServices ?? [] as $service)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3">
                                    @if(!empty($service->image))
                                        <img src="{{ \App\Support\Media::url($service->image) }}" alt="{{ $service->title }}" class="h-12 w-16 rounded-lg object-cover border">
                                    @else
                                        <span class="text-xs text-gray-400">No image</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $service->title }}</td>
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ \Illuminate\Support\Str::limit($service->description, 90) }}
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-600">
                                    {{ $service->link ?? '-' }}
                                </td>
                                <td class="px-4 py-3">
                                    <form action="{{ route('admin.consultation.services.status.update', $service->id) }}" method="POST">
                                        @csrf
                                        <select name="status"
                                                class="rounded-lg border px-3 py-1.5 text-xs font-semibold focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 {{ $service->status === 'enable' ? 'bg-emerald-100 text-emerald-700 border-emerald-200' : 'bg-rose-100 text-rose-700 border-rose-200' }}"
                                                onchange="this.form.submit()">
                                            <option value="enable" {{ $service->status === 'enable' ? 'selected' : '' }}>Enable</option>
                                            <option value="disable" {{ $service->status === 'disable' ? 'selected' : '' }}>Disable</option>
                                        </select>
                                    </form>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <a href="{{ route('admin.consultation.services.edit', $service->id) }}"
                                           class="inline-flex items-center rounded-lg border border-indigo-200 px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-50">
                                            Edit
                                        </a>
                                        <form action="{{ route('admin.consultation.services.destroy', $service->id) }}" method="POST" onsubmit="return confirm('Delete this service?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="inline-flex items-center rounded-lg border border-rose-200 px-3 py-1.5 text-xs font-semibold text-rose-700 hover:bg-rose-50">
                                                Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-sm text-gray-500">
                                    No consultation services found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

@endsection
@push('script')
@endpush
