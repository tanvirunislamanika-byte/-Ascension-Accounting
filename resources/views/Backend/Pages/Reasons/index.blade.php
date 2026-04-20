@extends('Backend.Layouts.master')
@section('title', 'Dashboard')
@section('master-content')
 <div class="px-6 w-full">
    <div class="flex items-center justify-between mb-6">
        <h1 class="text-2xl font-bold text-gray-800">Reasons</h1>
        <a href="{{ route('admin.reasons.create') }}" class="px-4 py-2 bg-indigo-600 text-white rounded-lg hover:bg-indigo-700 transition">+ Add New Reason</a>
    </div>
    
    <div class="px-6 w-full">
        
        
        <!-- Responsive Wrapper: Adds horizontal scroll on small devices -->
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-500">
                
                <!-- Table Header -->
                <thead class="text-xs text-gray-700 uppercase bg-slate-100 border-b">
                    <tr>
                        <th scope="col" class="px-6 py-3">Icon</th>
                        <th scope="col" class="px-6 py-3">Title</th>
                        <th scope="col" class="px-6 py-3">Description</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                
                <!-- Table Body -->
                <tbody>
    @forelse($reasons as $reason)
    <tr class="bg-white border-b hover:bg-gray-50">
<td class="px-6 py-4 whitespace-nowrap">
                @if($reason->icon)
                <img src="{{ \App\Support\Media::url($reason->icon) }}" alt="{{ $reason->title }}" class="w-10 h-10 rounded-full object-cover">
            @else
                <img src="https://via.placeholder.com/40x40/3B82F6/FFFFFF?text=I1" alt="Icon" class="w-10 h-10 rounded-full object-cover">
            @endif
        </td>

        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
            {{ $reason->title }}
        </th>

        <td class="px-6 py-4">
            {{ \Illuminate\Support\Str::limit($reason->description, 80) }}
        </td>

        <td class="px-6 py-4">
            

<select 
class="status-select block w-full px-3 py-1.5 text-xs font-semibold border-0 rounded-full cursor-pointer
@if($reason->status == 'enable') bg-green-100 text-green-800
@elseif($reason->status == 'disable') bg-red-100 text-red-800
@endif"
data-id="{{ $reason->id }}"
>

<option class="text-center w-6" value="enable" {{ $reason->status == 'enable' ? 'selected' : '' }}>
Enable
</option>

<option class="text-center w-6" value="disable" {{ $reason->status == 'disable' ? 'selected' : '' }}>
Disable
</option>

</select>

</td>
        </td>
    </tr>
    @empty
    <tr>
        <td colspan="4" class="px-6 py-4 text-center text-gray-500">
            No reasons found
        </td>
    </tr>
    @endforelse
</tbody>
            </table>
        </div>

    </div>
    
</div>
<script>

document.querySelectorAll('.status-select').forEach(select => {

select.addEventListener('change', function(){

let status = this.value;
let id = this.dataset.id;

// remove old color
this.classList.remove(
'bg-green-100','text-green-800',
'bg-red-100','text-red-800'
);

// apply new color
if(status === 'enable'){
this.classList.add('bg-green-100','text-green-800');
}

if(status === 'disable'){
this.classList.add('bg-red-100','text-red-800');
}

// update database
fetch("{{ route('admin.reasons.status.update') }}", {

method: "POST",

headers: {
"Content-Type": "application/json",
"X-CSRF-TOKEN": "{{ csrf_token() }}",
"Accept": "application/json"
},

body: JSON.stringify({
id: id,
status: status
})

});

});

});

</script>


@endsection
<!-- for clients edit and view card start -->

    

@push('script')
@endpush
