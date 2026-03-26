@extends('Backend.Layouts.master')
@section('title', 'Dashboard')
@section('master-content')
 <div class="px-6 w-full">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Services</h1>
        <a href="{{ route('admin.services.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">Add New Service</a>
    </div>
    <!-- Services Table -->
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Logo</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Service Name</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Description</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Link</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($services as $service)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($service->logo)
                            <img src="{{ asset('storage/' . $service->logo) }}" alt="{{ $service->service_name }} Logo" class="w-16 h-auto rounded">
                        @else
                            <span class="text-gray-400 italic">No Logo</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ $service->service_name }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">{{ Str::limit($service->description, 50) }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($service->link)
                            <a href="{{ $service->link }}" target="_blank" class="text-indigo-600 hover:underline">{{ Str::limit($service->link, 30) }}</a>
                        @else
                            <span class="text-gray-400 italic">No Link</span>   
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($service->status === 'enable')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">Enabled</span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">Disabled</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                        <a href="{{ route('admin.services.edit', $service->id) }}"
                                  class="text-indigo-600 hover:text-indigo-900 mr-4">
                                                     Edit
                        </a>
                        <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST" class="inline-block" onsubmit="return confirm('Are you sure you want to delete this service?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:text-red-900">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>


@endsection
<!-- for clients edit and view card start -->

    

@push('script')
@endpush