
@extends('Backend.Layouts.master')
@section('title', 'Dashboard')
@section('master-content')

<!-- CONTENT -->
<div class="container w-full px-6">

  <!-- Dashboard Stats -->
  <div class="dashboard-grid">
    <div class="stat-card primary">
      <div class="stat-header">
        <div class="stat-title">Total Revenue</div>
        <div class="stat-icon primary">
          <i class="fas fa-dollar-sign"></i>
        </div>
      </div>
      <div class="stat-value">$24,680</div>
      <div class="stat-change positive">
        <i class="fas fa-arrow-up"></i>
        <span>12.5% from last month</span>
      </div>
    </div>

    <div class="stat-card secondary">
      <div class="stat-header">
        <div class="stat-title">New Customers</div>
        <div class="stat-icon secondary">
          <i class="fas fa-users"></i>
        </div>
      </div>
      <div class="stat-value">1,482</div>
      <div class="stat-change positive">
        <i class="fas fa-arrow-up"></i>
        <span>8.2% from last month</span>
      </div>
    </div>

    <div class="stat-card success">
      <div class="stat-header">
        <div class="stat-title">Total Orders</div>
        <div class="stat-icon success">
          <i class="fas fa-shopping-bag"></i>
        </div>
      </div>
      <div class="stat-value">3,594</div>
      <div class="stat-change positive">
        <i class="fas fa-arrow-up"></i>
        <span>5.7% from last month</span>
      </div>
    </div>

    <div class="stat-card warning">
      <div class="stat-header">
        <div class="stat-title">Conversion Rate</div>
        <div class="stat-icon warning">
          <i class="fas fa-chart-pie"></i>
        </div>
      </div>
      <div class="stat-value">3.6%</div>
      <div class="stat-change negative">
        <i class="fas fa-arrow-down"></i>
        <span>1.2% from last month</span>
      </div>
    </div>
  </div>

  

  <!-- contact message start  -->
  <div class="w-full bg-white border mt-6 p-4 rounded overflow-hidden">
      <h2 class="text-[14px] md:text-2xl font-bold text-gray-800">User Messages</h2>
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
  <!-- contact message end -->

</div>
<!-- CONTENT -->
@endsection

@push('script')
<script>
  document.querySelectorAll('.status-select').forEach(select => {
      select.addEventListener('change', function () {
          let status = this.value;
          let id = this.dataset.id;
          let currentSelect = this;

          // remove previous colors
          currentSelect.classList.remove(
              'bg-orange-100','text-orange-800',
              'bg-blue-100','text-blue-800',
              'bg-green-100','text-green-800',
              'bg-red-100','text-red-800'
          );

          // apply new color
          switch (status) {
              case 'pending':
                  currentSelect.classList.add('bg-orange-100','text-orange-800');
                  break;
              case 'contacted':
                  currentSelect.classList.add('bg-blue-100','text-blue-800');
                  break;
              case 'confirmed':
                  currentSelect.classList.add('bg-green-100','text-green-800');
                  break;
              case 'cancelled':
                  currentSelect.classList.add('bg-red-100','text-red-800');
                  break;
          }

           {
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
          })
          .then(response => response.json())
          .then(data => {
              if (data.success) {
                  // alert(data.message);
              } else {
                  alert("Failed to update status");
              }
          })
          .catch(error => {
              console.log(error);
              alert("Something went wrong");
          });
      });
  });
</script>
@endpush
