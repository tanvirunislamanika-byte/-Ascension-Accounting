
@extends('Backend.Layouts.master')
@section('title', 'Dashboard')
@section('master-content')

    

    <div class="px-6 w-full">
        <h2 class="text-2xl font-semibold text-gray-800 mb-4">User Messages</h2>
        <!-- Responsive Wrapper: Scrolls horizontally on small screens -->
        <div class="relative overflow-x-auto shadow-md sm:rounded-lg">
            <table class="w-full text-sm text-left text-gray-500">
                
                <!-- Table Header -->
                <thead class="text-xs text-gray-700 uppercase bg-indigo-50">
                    <tr>
                        <th scope="col" class="px-6 py-3">Name</th>
                        <th scope="col" class="px-6 py-3">Email</th>
                        <th scope="col" class="px-6 py-3">Phone Number</th>
                        <th scope="col" class="px-6 py-3">Message</th>
                        <th scope="col" class="px-6 py-3">Status</th>
                    </tr>
                </thead>
                
                <!-- Table Body -->
                <tbody>
                    <!-- Row 1 -->
                     @foreach($contact as $contact)
                    <tr class="bg-white border-b hover:bg-gray-50">
                        <th scope="row" class="px-6 py-4 font-medium text-gray-900 whitespace-nowrap">
                            {{ $contact->name }}
                        </th>
                        <td class="px-6 py-4">{{ $contact->email }}</td>
                        <td class="px-6 py-4">{{ $contact->phone }}</td>
                        <td class="px-6 py-4 max-w-xs">{{ $contact->message }}</td>
                        <td class="px-6 py-4">
                            <select 
                                    class="status-select block w-full px-3 py-1.5 text-xs font-semibold border-0 rounded-full focus:ring-2 focus:ring-indigo-500 cursor-pointer
                                    @if($contact->status == 'pending') bg-orange-100 text-orange-800
                                    @elseif($contact->status == 'contacted') bg-blue-100 text-blue-800
                                    @elseif($contact->status == 'confirmed') bg-green-100 text-green-800
                                    @elseif($contact->status == 'cancelled') bg-red-100 text-red-800
                                    @endif"
                                    data-id="{{ $contact->id }}"
                                >

                                <option value="pending" {{ $contact->status == 'pending' ? 'selected' : '' }}>
                                Pending
                                </option>

                                <option value="contacted" {{ $contact->status == 'contacted' ? 'selected' : '' }}>
                                Contacted
                                </option>

                                <option value="confirmed" {{ $contact->status == 'confirmed' ? 'selected' : '' }}>
                                Accepted
                                </option>

                                <option value="cancelled" {{ $contact->status == 'cancelled' ? 'selected' : '' }}>
                                Rejected
                                </option>

                            </select>
                        </td>

                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    
<script>
    document.querySelectorAll('.status-select').forEach(select => {

        select.addEventListener('change', function() {

            let status = this.value;
            let id = this.dataset.id;

            // remove old color classes
            this.classList.remove(
                'bg-orange-100','text-orange-800',
                'bg-blue-100','text-blue-800',
                'bg-green-100','text-green-800',
                'bg-red-100','text-red-800'
            );

            // apply new color
            if(status === 'pending'){
                this.classList.add('bg-orange-100','text-orange-800');
            }

            if(status === 'contacted'){
                this.classList.add('bg-blue-100','text-blue-800');
            }

            if(status === 'confirmed'){
                this.classList.add('bg-green-100','text-green-800');
            }

            if(status === 'cancelled'){
                this.classList.add('bg-red-100','text-red-800');
            }

            // update database
            fetch("{{ route('admin.contact.status.update') }}", {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    "X-CSRF-TOKEN": "{{ csrf_token() }}"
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
@push('script')
@endpush