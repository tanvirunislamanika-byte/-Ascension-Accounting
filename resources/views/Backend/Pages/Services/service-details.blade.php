@extends('Backend.Layouts.master')
@section('title', 'Service Details Form')
@section('master-content')

<div class="w-full px-6 py-8">
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-sky-600">Admin Service Details</p>
            <h1 class="mt-2 text-3xl font-extrabold text-slate-900">{{ $service->service_name }}</h1>
            <p class="mt-2 text-sm text-slate-500">Fill out this form to manage the individual service details page content.</p>
        </div>
        <a href="{{ route('admin.services') }}" class="inline-flex items-center rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
            Back to Services
        </a>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700">
            Please check the form fields and try again.
        </div>
    @endif

    <form action="{{ route('admin.services.details.update', $service->id) }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 gap-6">
        @csrf
        @method('PUT')

        <div class="space-y-6 rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
            <div>
                <label for="page_title" class="mb-2 block text-sm font-semibold text-slate-800">Page Title</label>
                <input id="page_title" name="page_title" type="text" value="{{ old('page_title', $service->page_title ?: $service->service_name) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 outline-none transition focus:border-sky-500 focus:bg-white focus:ring-2 focus:ring-sky-500/20">
                @error('page_title')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="page_intro" class="mb-2 block text-sm font-semibold text-slate-800">Top Intro Text</label>
                <textarea id="page_intro" name="page_intro" rows="4" class="w-full resize-none rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 outline-none transition focus:border-sky-500 focus:bg-white focus:ring-2 focus:ring-sky-500/20">{{ old('page_intro', $service->page_intro ?: $service->description) }}</textarea>
                @error('page_intro')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="detail_heading" class="mb-2 block text-sm font-semibold text-slate-800">Content Heading</label>
                <input id="detail_heading" name="detail_heading" type="text" value="{{ old('detail_heading', $service->detail_heading ?: $service->service_name) }}" class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 outline-none transition focus:border-sky-500 focus:bg-white focus:ring-2 focus:ring-sky-500/20">
                @error('detail_heading')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="detail_content" class="mb-2 block text-sm font-semibold text-slate-800">Details Content</label>
                <textarea id="detail_content" name="detail_content" rows="12" class="w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-5 py-4 text-sm leading-7 text-slate-900 outline-none transition focus:border-sky-500 focus:bg-white focus:ring-2 focus:ring-sky-500/20">{{ old('detail_content', $service->detail_content) }}</textarea>
                <p class="mt-2 text-xs text-slate-400">Paste the full service details content here. Line breaks will be preserved on the frontend page.</p>
                @error('detail_content')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="detail_image" class="mb-2 block text-sm font-semibold text-slate-800">Upload Image</label>
                <input id="detail_image" name="detail_image" type="file" accept="image/*" onchange="previewServiceDetailImage(event)" class="block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 file:mr-4 file:rounded-full file:border-0 file:bg-sky-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-sky-700">
                @error('detail_image')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror

                <div id="detail-image-preview-wrapper" class="mt-4 overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 p-3 {{ $service->detail_image ? '' : 'hidden' }}">
                    <img
                        id="detail-image-preview"
                        src="{{ $service->detail_image ? asset('storage/' . $service->detail_image) : '' }}"
                        alt="{{ $service->service_name }}"
                        class="max-h-56 w-auto rounded-xl object-cover"
                    >
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <button type="submit" class="inline-flex items-center rounded-full bg-sky-600 px-6 py-3 text-sm font-bold text-white transition hover:bg-sky-700">
                    Save Service Details
                </button>
                <a href="{{ url('/services/' . $service->id) }}" target="_blank" class="inline-flex items-center rounded-full border border-slate-200 px-6 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                    Preview Frontend Page
                </a>
            </div>
        </div>
    </form>
</div>

@endsection

@push('script')
<script>
    function previewServiceDetailImage(event) {
        const file = event.target.files && event.target.files[0];
        const preview = document.getElementById('detail-image-preview');
        const wrapper = document.getElementById('detail-image-preview-wrapper');

        if (!file || !preview || !wrapper) {
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            preview.classList.remove('hidden');
            wrapper.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
</script>
@endpush
