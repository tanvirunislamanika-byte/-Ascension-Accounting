@extends('Backend.Layouts.master')
@section('title', isset($detail) ? 'Edit Service Detail' : 'Create Service Detail')
@section('master-content')

<div class="w-full px-6 py-8">
    <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.18em] text-sky-600">Service Details</p>
            <h1 class="mt-2 text-3xl font-extrabold text-slate-900">
                {{ isset($detail) ? 'Edit Detail for ' : 'Create Detail for ' }}{{ $service->service_name }}
            </h1>
            <p class="mt-2 text-sm text-slate-500">
                {{ isset($detail) ? 'Update the service detail information.' : 'Add a new service detail to your service page.' }}
            </p>
        </div>
        <a href="{{ route('admin.services.details', $service->id) }}" class="inline-flex items-center rounded-lg border border-slate-200 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
            Back to Details
        </a>
    </div>

    @if (session('success'))
        <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-medium text-emerald-700">
            {{ session('success') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-5 py-4 text-sm text-rose-700">
            <p class="font-semibold mb-2">Please check the errors below:</p>
            <ul class="list-inside list-disc">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ isset($detail) ? route('admin.service-details.update', $detail->id) : route('admin.service-details.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 gap-6">
        @csrf
        @if(isset($detail))
            @method('PUT')
        @endif

        <div class="space-y-6 rounded-[2rem] border border-slate-200 bg-white p-8 shadow-sm">
            <!-- Service ID (hidden for store, visible info for edit) -->
            <input type="hidden" name="service_id" value="{{ $service->id }}">

            <!-- Page Title -->
            <div>
                <label for="page_title" class="mb-2 block text-sm font-semibold text-slate-800">Page Title</label>
                <input 
                    id="page_title" 
                    name="page_title" 
                    type="text" 
                    placeholder="Enter page title"
                    value="{{ old('page_title', isset($detail) ? $detail->page_title : '') }}" 
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 outline-none transition focus:border-sky-500 focus:bg-white focus:ring-2 focus:ring-sky-500/20">
                @error('page_title')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Top Intro Text -->
            <div>
                <label for="top_intro_text" class="mb-2 block text-sm font-semibold text-slate-800">Introduction Text</label>
                <textarea 
                    id="top_intro_text" 
                    name="top_intro_text" 
                    rows="4" 
                    placeholder="Enter introductory text for the service detail"
                    class="w-full resize-none rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 outline-none transition focus:border-sky-500 focus:bg-white focus:ring-2 focus:ring-sky-500/20">{{ old('top_intro_text', isset($detail) ? $detail->top_intro_text : '') }}</textarea>
                @error('top_intro_text')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Content Heading -->
            <div>
                <label for="content_heading" class="mb-2 block text-sm font-semibold text-slate-800">Content Heading</label>
                <input 
                    id="content_heading" 
                    name="content_heading" 
                    type="text" 
                    placeholder="Enter content heading"
                    value="{{ old('content_heading', isset($detail) ? $detail->content_heading : '') }}" 
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 outline-none transition focus:border-sky-500 focus:bg-white focus:ring-2 focus:ring-sky-500/20">
                @error('content_heading')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Details Content -->
            <div>
                <label for="details_content" class="mb-2 block text-sm font-semibold text-slate-800">Details Content</label>
                <textarea 
                    id="details_content" 
                    name="details_content" 
                    rows="12" 
                    placeholder="Enter the main content for this service detail"
                    class="w-full rounded-[1.5rem] border border-slate-200 bg-slate-50 px-5 py-4 text-sm leading-7 text-slate-900 outline-none transition focus:border-sky-500 focus:bg-white focus:ring-2 focus:ring-sky-500/20">{{ old('details_content', isset($detail) ? $detail->details_content : '') }}</textarea>
                <p class="mt-2 text-xs text-slate-400">Enter the complete content. Line breaks will be preserved.</p>
                @error('details_content')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Image Upload -->
            <div>
                <label for="image" class="mb-2 block text-sm font-semibold text-slate-800">Image</label>
                <input 
                    id="image" 
                    name="image" 
                    type="file" 
                    accept="image/*" 
                    onchange="previewImage(event)" 
                    class="block w-full rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 file:mr-4 file:rounded-full file:border-0 file:bg-sky-600 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-white hover:file:bg-sky-700">
                @error('image')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror

                @if(isset($detail) && $detail->image)
                    <div class="mt-4 rounded-2xl border border-slate-200 bg-slate-50 p-4">
                        <p class="mb-3 text-xs font-semibold text-slate-600">Current Image:</p>
                        <img 
                            src="{{ \App\Support\Media::url($detail->image) }}" 
                            alt="{{ $detail->page_title }}" 
                            class="h-32 w-auto rounded-xl object-cover">
                    </div>
                @endif

                <div id="image-preview-wrapper" class="mt-4 hidden overflow-hidden rounded-2xl border border-slate-200 bg-slate-50 p-3">
                    <p class="mb-2 text-xs font-semibold text-slate-600">New Image Preview:</p>
                    <img 
                        id="image-preview" 
                        src="" 
                        alt="Preview" 
                        class="h-32 w-auto rounded-xl object-cover">
                </div>
            </div>

            <!-- Status -->
            <div>
                <label for="status" class="mb-2 block text-sm font-semibold text-slate-800">Status</label>
                <select 
                    id="status" 
                    name="status" 
                    class="w-full rounded-2xl border border-slate-200 bg-slate-50 px-5 py-3.5 text-sm text-slate-900 outline-none transition focus:border-sky-500 focus:bg-white focus:ring-2 focus:ring-sky-500/20">
                    <option value="enable" {{ old('status', isset($detail) ? $detail->status : 'enable') == 'enable' ? 'selected' : '' }}>Enable</option>
                    <option value="disable" {{ old('status', isset($detail) ? $detail->status : 'enable') == 'disable' ? 'selected' : '' }}>Disable</option>
                </select>
                @error('status')
                    <p class="mt-2 text-sm text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex flex-wrap gap-3 pt-4">
                <button 
                    type="submit" 
                    class="inline-flex items-center rounded-full bg-sky-600 px-8 py-3 text-sm font-bold text-white transition hover:bg-sky-700">
                    {{ isset($detail) ? 'Update Detail' : 'Create Detail' }}
                </button>
                <a 
                    href="{{ route('admin.services.details', $service->id) }}" 
                    class="inline-flex items-center rounded-full border border-slate-200 px-8 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-100">
                    Cancel
                </a>
            </div>
        </div>
    </form>
</div>

@endsection

@push('script')
<script>
    function previewImage(event) {
        const file = event.target.files && event.target.files[0];
        const preview = document.getElementById('image-preview');
        const wrapper = document.getElementById('image-preview-wrapper');

        if (!file || !preview || !wrapper) {
            return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
            preview.src = e.target.result;
            wrapper.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    }
</script>
@endpush
