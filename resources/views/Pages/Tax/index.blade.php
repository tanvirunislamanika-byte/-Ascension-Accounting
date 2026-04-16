@extends('layouts.app')
@section('title', optional($serviceDetail)->page_title ?: 'Tax Services')
@section('app-content')

 
     <!-- Hero Section with NEW Image -->
    <section class="relative h-[300px] md:h-[450px] w-full overflow-hidden">
    
    <img src="https://images.unsplash.com/photo-1454165804606-c3d57bc86b40?auto=format&fit=crop&w=1920&q=80" 
         class="absolute inset-0 w-full h-full object-cover">

    <div class="absolute inset-0 bg-[#0C4A6E]/70"></div>

    <div class="relative z-10 h-full flex flex-col justify-center items-center text-center px-4">
        
        <!-- Breadcrumb -->
        <div class="text-sm mb-4 bg-white/10 px-4 py-2 rounded-full backdrop-blur-sm">
            <a href="{{ route('home') }}" class="text-sky-200 hover:text-white">Home</a>
            <i class="fas fa-chevron-right text-xs mx-2 text-sky-300"></i>
            <span class="text-white">
                {{ optional($serviceDetail)->page_title ?: 'Tax Services' }}
            </span>
        </div>

        <!-- Title -->
        <h1 class="text-4xl md:text-6xl font-extrabold text-white">
            {{ optional($serviceDetail)->page_title ?: 'Tax Services' }}
        </h1>

        <!-- Subtitle -->
        <p class="text-sky-100 mt-4 text-lg max-w-2xl">
            {{ optional($serviceDetail)->top_intro_text ?: 'Tax Services Description' }}
        </p>
    </div>
</section>


    
    <!-- Main Content Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Intro Highlight Box -->
            <div class="bg-white p-10 rounded-2xl shadow-xl mb-16 border-l-4 border-sky-500 relative overflow-hidden">

                {{-- decorative background circle --}}
                <div class="absolute top-0 right-0 w-32 h-32 bg-sky-50 rounded-full -mr-16 -mt-16 z-0"></div>

                {{-- 🔥 DB image (top-right fixed) --}}
                @if(optional($serviceDetail)->image)
                    <img src="https://encrypted-tbn0.gstatic.com/images?q=tbn:ANd9GcRUkUldxMY_-azYPDMEsrX0qjtKkjN6pnkqNw&s"
                        alt="Service Image"
                        class="absolute top-4 right-4 w-auto h-[300px] object-contain z-10">
                @endif

                <div class="relative z-10">

                    {{-- heading --}}
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-sky-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-user-tie text-2xl text-[#0C4A6E]"></i>
                        </div>

                        <h2 class="text-2xl md:text-3xl font-bold text-[#0C4A6E]">
                            {{ optional($serviceDetail)->content_heading ?: 'Tax Services' }}
                        </h2>
                    </div>

                    @php
                        $points = explode("\n", optional($serviceDetail)->details_content);
                    @endphp

                    <ul class="space-y-3 text-gray-700 text-lg pl-2">
                        @foreach($points as $point)
                            @if(trim($point))
                                <li class="leading-relaxed">
                                    {{ trim($point) }}
                                </li>
                            @endif
                        @endforeach
                    </ul>

                </div>
            </div>

                <!-- Fallback static content if no dynamic content exists -->
                <!-- Grid Layout for Detailed Content -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
                    
                    <!-- Card 1: Filing Basics -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500">
                        <div class="w-14 h-14 bg-sky-100 rounded-lg flex items-center justify-center mb-5">
                            <i class="fas fa-file-invoice text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h3 class="text-xl font-bold text-sky-900 mb-4">Filing Basics</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Filing an Individual Tax Return is a very important part of the federal taxing system. Whether you're self-employed or employed by a business, you'll need to file an Individual Income Tax Return every year. Forms can be either electronic or hard-copy and must be submitted to the appropriate ATO office by the due date.
                        </p>
                    </div>

                    <!-- Card 2: Residency & Exemptions -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500">
                        <div class="w-14 h-14 bg-sky-100 rounded-lg flex items-center justify-center mb-5">
                            <i class="fas fa-globe text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h3 class="text-xl font-bold text-sky-900 mb-4">Residency & Exemptions</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            A basic requirement is that the person must be an Australian resident for at least 90 days. If the individual has lived outside of Australia for six years or less, then he or she can claim an exemption. If you have foreign residence, you must report your foreign income to the ATO.
                        </p>
                    </div>

                    <!-- Card 3: Deductions -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500">
                        <div class="w-14 h-14 bg-sky-100 rounded-lg flex items-center justify-center mb-5">
                            <i class="fas fa-calculator text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h3 class="text-xl font-bold text-sky-900 mb-4">Deductions & Preparation</h3>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Take into consideration any foreign-sourced income. While Australian residents are given credit for foreign tax paid, the credit amount is limited. There are also general tax deductions against employment income that aren't reimbursed by the employer. Make sure to review your out-of-pocket work-related expenses.
                        </p>
                    </div>

                </div>

                <!-- Information Process Section -->
                <div class="bg-gradient-to-br from-sky-50 to-white rounded-3xl p-10 md:p-16 mb-16 border border-sky-100">
                    <div class="max-w-4xl mx-auto">
                        <h2 class="text-3xl font-bold text-[#0C4A6E] mb-8 text-center">The Filing Process</h2>
                        
                        <div class="space-y-8">
                            <!-- Info Block 1 -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 bg-[#0C4A6E] text-white rounded-full flex items-center justify-center font-bold mr-4 shadow-md">1</div>
                                <div>
                                    <h4 class="text-lg font-bold text-gray-800 mb-1">Processing Methods</h4>
                                    <p class="text-gray-600">Generally, the ATO will process your tax return if you file it electronically. If you don't have a computer, you can lodge your Individual Tax Return by mail. Options include online, in person, or by phone. The ATO's website has links to the forms and instructions you need.</p>
                                </div>
                            </div>

                            <!-- Info Block 2 -->
                            <div class="flex items-start">
                                <div class="flex-shrink-0 w-10 h-10 bg-[#0C4A6E] text-white rounded-full flex items-center justify-center font-bold mr-4 shadow-md">2</div>
                                <div>
                                    <h4 class="text-lg font-bold text-gray-800 mb-1">Document Download</h4>
                                    <p class="text-gray-600">You can download your income statement and superannuation contributions through NetBank and CommSec. Most documents can be downloaded from various providers, including your employer and the ATO. You can also download your interest summary and financial year summary from your bank.</p>
                                </div>
                            </div>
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


