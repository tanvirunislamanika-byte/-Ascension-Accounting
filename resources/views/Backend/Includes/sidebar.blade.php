@php
    $configer = App\Models\Configer::latest()->first();
    $logo = $configer->logo ?? null;
@endphp
    <!-- Sidebar -->
    <aside class="sidebar" id="sidebar">
      <div class="sidebar-header">
        <div class="logo h-auto ">
          <div class="w-[70px] h-auto  p-0">
              @if(!empty($logo))
                  <img src="{{ asset($logo) }}" alt="Logo" class="w-full h-full object-contain">
              @else
                  <img src="{{ asset('logo.png') }}" alt="Logo" class="w-full h-full object-contain">
              @endif
          </div>
          <span class="text-[14px]">{{ $configer->name }}</span>
        </div>
        <div class="close-sidebar" id="closeSidebar">
          <i class="fas fa-times"></i>
        </div>
      </div>

      <div class="sidebar-content min-h-[80vh]">
        <div class="sidebar-section">
          <div class="sidebar-section-title">Main</div>
          <ul class="sidebar-nav">
          <a href="{{ url('admin/dashboard') }}">
            <li class="sidebar-nav-item {{ request()->is('admin/dashboard') ? 'active' : '' }}"> 
              <i class="fas fa-home"></i>
              <span>Dashboard</span>
            </li>
           
        
          <a href="{{ route('admin.services') }}">
              <li class="sidebar-nav-item {{ request()->routeIs('admin.services') ? 'active' : '' }}">
                 <i class="fa-solid fa-list"></i>
                  <span>Services</span>
              </li>
          </a>
          <a href="{{ route('admin.clients') }}">
              <li class="sidebar-nav-item {{ request()->routeIs('admin.clients') ? 'active' : '' }}">
                  <i class="fa-solid fa-user-tie"></i>
                  <span>Clients</span>
              </li>
          </a>
          <a href="{{ route('admin.about') }}">
              <li class="sidebar-nav-item {{ request()->routeIs('admin.about') ? 'active' : '' }}">
                 <i class="fa-solid fa-circle-info"></i>
                  <span>About</span>
              </li>
          </a>
            <!-- <li class="sidebar-nav-item">
              <i class="fas fa-shopping-cart"></i>
              <span>Orders</span>
              <span class="badge">12</span>
            </li> -->
            <a href="{{ route('admin.reviews') }}">
              <li class="sidebar-nav-item {{ request()->routeIs('admin.reviews') ? 'active' : '' }}">
                <i class="fa-regular fa-comments"></i>
                <span>Reviews</span>
              </li>
            </a>
             <a href="{{ route('admin.consultation.services') }}">
              <li class="sidebar-nav-item {{ request()->routeIs('admin.consultation.services') ? 'active' : '' }}">
                <i class="fa-regular fa-comments"></i>
                <span>Consultation Services</span>
              </li>
            </a>
            <a href="{{ route('admin.reasons.index') }}">
              <li class="sidebar-nav-item {{ request()->routeIs('admin.reasons.index') ? 'active' : '' }}">
                  <i class="fa-solid fa-list-check"></i>
                <span>Reasons</span>
              </li>
            </a>
            <a href="{{ route('admin.contact.index') }}">
              <li class="sidebar-nav-item {{ request()->routeIs('admin.contact.index') ? 'active' : '' }}">
                <i class="fa-solid fa-phone"></i>
                <span>Contact</span>
              </li>
            </a>
          </ul>
        </div>

        <div class="sidebar-section">
          <div class="sidebar-section-title">Management</div>
          <ul class="sidebar-nav">
            <a href="{{ route('admin.configure') }}">
              <li class="sidebar-nav-item {{ request()->routeIs('admin.configure') ? 'active' : '' }}">
                <i class="fas fa-cog"></i>
                <span>Settings</span>
              </li>
            </a>
          </ul>
        </div>
      </div>


    </aside>
