
@extends('Backend.Layouts.master')
@section('title', 'Dashboard')
@section('master-content')


<div class="max-w-3xl mx-auto bg-white p-6 rounded shadow">

    <h2 class="text-xl font-bold mb-6">Edit Service</h2>

    <form action="{{ route('admin.services.update', $service->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <!-- Service Name -->
        <div class="mb-4">
            <label class="block font-medium">Service Name</label>
            <input type="text" name="service_name" value="{{ $service->service_name }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- Description -->
        <div class="mb-4">
            <label class="block font-medium">Description</label>
            <textarea name="description" class="w-full border rounded p-2">{{ $service->description }}</textarea>
        </div>

        <!-- Link -->
        <div class="mb-4">
            <label class="block font-medium">Service Link</label>
            <input type="text" name="link" value="{{ $service->link }}"
                   class="w-full border rounded p-2">
        </div>

        <!-- Status -->
        <div class="mb-4">
            <label class="block font-medium">Status</label>
            <select name="status" class="w-full border rounded p-2">
                <option value="enable" {{ $service->status == 'enable' ? 'selected' : '' }}>Enable</option>
                <option value="disable" {{ $service->status == 'disable' ? 'selected' : '' }}>Disable</option>
            </select>
        </div>

        <!-- Logo -->
        <div class="mb-4">
            <label class="block font-medium">Logo</label>

            @if($service->logo)
                <img src="{{ \App\Support\Media::url($service->logo) }}" class="w-20 mb-2">
            @endif

            <input type="file" name="logo">
        </div>

        <button type="submit"
                class="bg-indigo-600 text-white px-6 py-2 rounded">
            Update Service
        </button>

    </form>

</div>
@endsection
<!-- for clients edit and view card start -->


@push('script')
@endpush
