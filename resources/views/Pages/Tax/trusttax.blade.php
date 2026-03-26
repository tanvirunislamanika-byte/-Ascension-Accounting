@extends('layouts.app')
@section('title', 'Contact Us')
@section('app-content')

<!-- Hero Section with Modern Image -->
    <section class="relative h-96 w-full overflow-hidden">
        <!-- Professional Legal/Trust Image -->
        <img src="https://images.unsplash.com/photo-1505664194779-8beaceb93744?ixlib=rb-4.0.3&auto=format&fit=crop=w=1920&q=80" 
             alt="Trust and Security" 
             class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-[#0C4A6E]/60"></div>

        <div class="relative z-10 h-full flex flex-col justify-center items-center text-center px-4">
            <!-- Breadcrumb -->
            <div class="text-sm mb-4 bg-white/10 px-4 py-2 rounded-full backdrop-blur-sm">
                <a href="#" class="text-sky-100 hover:text-white transition">Home</a>
                <i class="fas fa-chevron-right text-xs mx-2 text-sky-200"></i>
                <span class="text-white font-medium">Trust TAX Return (TTR)</span>
            </div>
            <!-- Title -->
            <h1 class="text-5xl md:text-7xl font-extrabold text-white uppercase tracking-wide drop-shadow-lg">
                Trust TAX Return
            </h1>
            <p class="text-sky-50 mt-4 text-xl max-w-2xl font-light">
                Secure your assets and minimize tax legally.
            </p>
        </div>
    </section>

    <!-- Main Content Section with Cards -->
    <section class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Intro Highlight Box -->
            <div class="bg-white p-10 rounded-3xl shadow-xl mb-16 border-l-4 border-sky-500 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-sky-50 rounded-full -mr-16 -mt-16 z-0"></div>
                <div class="relative z-10">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-sky-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-folder-open text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-bold text-[#0C4A6E]">Trust TAX Return (TTR)</h2>
                    </div>
                    <p class="text-gray-700 text-lg leading-relaxed mb-4">
                        Ascension Accounting offers a comprehensive range of services to all our clients. We are an accounting firm based in Sydney, Australia serving clients in Australia.
                    </p>
                    <p class="text-gray-600 text-base leading-relaxed">
                        Trust tax structure is very widely used in Australia to reduce tax bills and as an asset protection tool.
                    </p>
                </div>
            </div>

            <!-- Key Features Grid -->
            <div class="mb-16">
                <h3 class="text-2xl font-bold text-[#0C4A6E] mb-8 text-center">Why Choose Trust Structure?</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <!-- Card 1: Asset Protection -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500 text-center">
                        <div class="w-14 h-14 bg-sky-100 rounded-lg flex items-center justify-center mx-auto mb-5">
                            <i class="fas fa-shield-alt text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h4 class="text-xl font-bold text-sky-900 mb-3">Asset Protection</h4>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Trust tax structure is widely used in Australia as a powerful asset protection tool to safeguard your wealth.
                        </p>
                    </div>

                    <!-- Card 2: Tax Savings -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500 text-center">
                        <div class="w-14 h-14 bg-sky-100 rounded-lg flex items-center justify-center mx-auto mb-5">
                            <i class="fas fa-piggy-bank text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h4 class="text-xl font-bold text-sky-900 mb-3">Reduce Tax Bills</h4>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            If planned properly, trusts can save you a lot of money in tax legally. We help you implement effective tax-saving strategies.
                        </p>
                    </div>

                    <!-- Card 3: Expert Advice -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500 text-center">
                        <div class="w-14 h-14 bg-sky-100 rounded-lg flex items-center justify-center mx-auto mb-5">
                            <i class="fas fa-user-tie text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h4 class="text-xl font-bold text-sky-900 mb-3">Specialist Advisers</h4>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            We are specialist Trust tax return advisers in Sydney. We don’t just prepare returns; we advise on long-term strategies.
                        </p>
                    </div>

                </div>
            </div>

            <!-- Strategy Section -->
            <div class="bg-white rounded-3xl shadow-xl p-10 md:p-12 mb-16 border border-sky-100">
                <div class="max-w-4xl mx-auto">
                    <h3 class="text-2xl font-bold text-[#0C4A6E] mb-6 text-center">Our Approach</h3>
                    
                    <div class="space-y-5">
                        <p class="text-gray-600 leading-relaxed">
                            We don’t believe in just preparing tax returns but advise our clients on various tax-saving strategies we built over a long period of time. Our goal is to ensure your trust structure is optimized for maximum efficiency.
                        </p>
                        
                        <ul class="space-y-4 mt-6">
                            <li class="flex items-start bg-sky-50 p-4 rounded-lg">
                                <i class="fas fa-check-circle text-sky-500 mt-1 mr-4"></i>
                                <span class="text-gray-700">Legally minimize your tax liabilities.</span>
                            </li>
                            <li class="flex items-start bg-sky-50 p-4 rounded-lg">
                                <i class="fas fa-check-circle text-sky-500 mt-1 mr-4"></i>
                                <span class="text-gray-700">Ensure full compliance with ATO regulations.</span>
                            </li>
                            <li class="flex items-start bg-sky-50 p-4 rounded-lg">
                                <i class="fas fa-check-circle text-sky-500 mt-1 mr-4"></i>
                                <span class="text-gray-700">Strategic asset protection planning.</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <!-- Guarantee / Call to Action -->
            <div class="bg-[#0C4A6E] rounded-3xl p-10 md:p-12 text-center relative overflow-hidden shadow-2xl">
                <!-- Decorative elements -->
                <div class="absolute top-0 left-0 w-40 h-40 bg-sky-800 rounded-full opacity-20 blur-2xl"></div>
                <div class="absolute bottom-0 right-0 w-60 h-60 bg-sky-700 rounded-full opacity-20 blur-2xl"></div>
                
                <div class="relative z-10">
                    <i class="fas fa-shield-alt text-5xl text-sky-400 mb-6"></i>
                    <h2 class="text-3xl md:text-4xl font-bold text-white mb-4">Our Guarantee</h2>
                    <p class="text-sky-100 text-xl max-w-3xl mx-auto mb-8">
                        Rest assured we guarantee you maximum tax savings not by saying only but by doing it for our hundreds of clients.
                    </p>
                    <a href="#contact" class="inline-block bg-white text-[#0C4A6E] font-bold px-10 py-4 rounded-full hover:bg-sky-50 transition transform hover:scale-105 shadow-lg">
                        Contact Us
                    </a>
                </div>
            </div>

        </div>
    </section>
    



@endsection

