
@extends('layouts.app')
@section('title', 'About Us')
@section('app-content')
    <!-- Main Content -->
     <section class="mt-[10rem] mb-[8rem] px-3">
        <div class="container mx-auto max-w-7xl">
            
            <!-- Section Header -->
            <div class="text-center mb-16">
                <span class="inline-block px-3 py-1 bg-amber-100 text-amber-700 rounded-full text-xs font-semibold tracking-wide uppercase mb-3">Trusted Partners</span>
                <h2 class="text-3xl md:text-4xl font-bold text-slate-900 mb-4">Our Happy Clients</h2>
                <p class="text-slate-500 max-w-2xl mx-auto">We are proud to work with industry leaders and innovators. Here are some of the companies we've had the pleasure of serving.</p>
            </div>

            <!-- Clients Grid -->
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">

                @forelse($clients as $client)
                    <!-- Dynamic Client Card -->
                    <div class="group bg-white p-6 rounded-xl border border-slate-200 shadow-sm hover:shadow-lg hover:-translate-y-1 transition-all duration-300 flex flex-col items-center justify-center text-center h-full">
                        <div class="w-auto h-[100px] bg-white rounded-xl border-2 p-2 flex items-center justify-center mb-4 border-transparent group-hover:border-[var(--primary-color)] group-hover:shadow-sm transition-all duration-300">
                            <!-- Dynamic Image Source -->
                            <img class="h-full w-full rounded object-contain" src="{{ \App\Support\Media::url($client->logo) }}" alt="{{ $client->name }}">
                        </div>
                        <h3 class="font-semibold text-slate-800">{{ $client->name }}</h3>
                    </div>
                @empty
                    <!-- Optional: Fallback if no clients exist, keeps grid intact -->
                    <div class="col-span-full text-center py-8 text-slate-400">
                        No clients found in the database.
                    </div>
                @endforelse

            </div>
        </div>
    </section>
    <!-- Initialize Icons -->
    <script>
        lucide.createIcons();
    </script>
    <!-- Main Content end -->
@endsection
    
