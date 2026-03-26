@extends('Backend.Layouts.app')

@section('app-content')
 <div class="body_container w-full">
  <!-- Main Sidebar Container -->
  @includeIf('Backend.Includes.sidebar')

    <!-- Main Content -->
         <!-- Main Content -->
    <main class="main-content" id="mainContent">
      @includeIf('Backend.Includes.navbar')
      @yield('master-content')

    <!--footer content-->
    @includeIf('Backend.Includes.footer')
    <!--footer content end-->
  </main>
</div>
@endsection
