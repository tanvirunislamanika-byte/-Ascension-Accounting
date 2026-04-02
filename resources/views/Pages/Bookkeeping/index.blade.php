@extends('layouts.app')
@section('title', 'Contact Us')
@section('app-content')

 <!-- Hero Section with Modern Image -->
    <section class="relative h-96 w-full overflow-hidden">
        <!-- Modern Business Data/Reporting Image -->
        <img src="https://images.unsplash.com/photo-1460925895917-afdab827c52f?ixlib=rb-4.0.3&auto=format&fit=crop=w=1920&q=80" 
             alt="Business Reporting and Analytics" 
             class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-[#0C4A6E]/60"></div>

        <div class="relative z-10 h-full flex flex-col justify-center items-center text-center px-4">
            <!-- Breadcrumb -->
            <div class="text-sm mb-4 bg-white/10 px-4 py-2 rounded-full backdrop-blur-sm">
                <a href="#" class="text-sky-100 hover:text-white transition">Home</a>
                <i class="fas fa-chevron-right text-xs mx-2 text-sky-200"></i>
                <span class="text-white font-medium">{{ optional($serviceDetail)->page_title ?: 'Bookkeeping Services' }}</span>
            </div>
            <!-- Title -->
            <h1 class="text-4xl md:text-6xl font-extrabold text-white uppercase tracking-wide drop-shadow-lg">
                {{ optional($serviceDetail)->page_title ?: 'Bookkeeping Services' }}
            </h1>
            <p class="text-sky-50 mt-4 text-xl max-w-2xl font-light">
                {{ optional($serviceDetail)->top_intro_text ?: 'Accurate reporting for GST, PAYG, and tax obligations.' }}
            </p>
        </div>
    </section>

    <!-- Main Content Section -->
    <section class="py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Intro Highlight Box -->
            <div class="bg-white p-10 rounded-3xl shadow-xl mb-16 border-l-4 border-sky-500 relative overflow-hidden">
                <div class="absolute top-0 right-0 w-32 h-32 bg-sky-50 rounded-full -mr-16 -mt-16 z-0"></div>
                <div class="relative z-10">
                    <div class="flex items-center mb-4">
                        <div class="w-12 h-12 bg-sky-100 rounded-full flex items-center justify-center mr-4">
                            <i class="fas fa-file-invoice-dollar text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-bold text-[#0C4A6E]">{{ optional($serviceDetail)->content_heading ?: 'Bookkeeping Services' }}</h2>
                    </div>
                    {!! optional($serviceDetail)->details_content ?: 'Ascension Accounting offers a comprehensive range of services to all our clients. We are an accounting firm based in Sydney, Australia serving clients in Australia.</p><p class="text-gray-600 text-base leading-relaxed">When you report monthly, quarterly, or yearly, ensure that your records are true and accurate. You should submit BAS on time to avoid late fees and penalties and to ensure that you’re claiming all the GST credits you’re entitled to.</p>' !!}
                    <p class="text-gray-700 text-lg leading-relaxed">
                    
                </div>
            </div>

            <!-- What is BAS & Lodging Methods Grid -->
            
           @if($serviceDetail && $serviceDetail->details_content)
                <div class="dynamic-content">
                    {!! $serviceDetail->details_content !!}
                </div>
            @else
                <!-- Fallback static content if no dynamic content exists -->
                <!-- Grid Layout for Detailed Content -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 mb-16">
                    
                    <!-- Card 1: What is BAS -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500">
                        <div class="w-14 h-14 bg-sky-100 rounded-lg flex items-center justify-center mb-5">
                            <i class="fas fa-clipboard-list text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h4 class="text-xl font-bold text-sky-900 mb-3">What is a BAS?</h4>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            A Business Activity Statement is a form reporting your tax obligations. It reports GST, pay-as-you-go withholding, and luxury car tax. This form must be filed every year by all registered businesses in Australia to show the net GST collected throughout the year.
                        </p>
                    </div>

                    <!-- Card 2: Lodging Methods -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500">
                        <div class="w-14 h-14 bg-sky-100 rounded-lg flex items-center justify-center mb-5">
                            <i class="fas fa-paper-plane text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h4 class="text-xl font-bold text-sky-900 mb-3">How to Lodge</h4>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            The most convenient way is using accounting software. You can lodge online, via phone, or through mail. While you can do it yourself, hiring a registered agent ensures accuracy. The ATO sends the BAS form prior to the due date.
                        </p>
                    </div>

                </div>
            </div>

            <!-- Reporting Frequency Section -->
            <div class="bg-gradient-to-br from-sky-50 to-white rounded-3xl p-10 md:p-16 mb-16 border border-sky-100">
                <div class="max-w-4xl mx-auto">
                    <h3 class="text-2xl font-bold text-[#0C4A6E] mb-8 text-center">Reporting Frequency & Thresholds</h3>
                    
                    <div class="space-y-8">
                        <!-- Info Block 1 -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-10 h-10 bg-[#0C4A6E] text-white rounded-full flex items-center justify-center font-bold mr-4 shadow-md">1</div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 mb-1">Monthly Reporting</h4>
                                <p class="text-gray-600">If you have a small turnover, you can report your activity statement every month.</p>
                            </div>
                        </div>

                        <!-- Info Block 2 -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-10 h-10 bg-[#0C4A6E] text-white rounded-full flex items-center justify-center font-bold mr-4 shadow-md">2</div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 mb-1">Quarterly Reporting</h4>
                                <p class="text-gray-600">Most businesses lodge quarterly. You must submit it on time each quarter to avoid financial penalties.</p>
                            </div>
                        </div>

                        <!-- Info Block 3 -->
                        <div class="flex items-start">
                            <div class="flex-shrink-0 w-10 h-10 bg-[#0C4A6E] text-white rounded-full flex items-center justify-center font-bold mr-4 shadow-md">3</div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 mb-1">Annual Reporting</h4>
                                <p class="text-gray-600">Depending on turnover, you can choose to file yearly. You’ll need a BAS if you make over $150,000 per year, or if you make less than $75,000 with GST registration.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Why Choose Us Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                
                <!-- Feature 1 -->
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-sky-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-user-check text-2xl text-[#0C4A6E]"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Registered Agents</h4>
                    <p class="text-gray-500 text-sm">Our registered BAS bookkeepers work directly with the ATO to ensure your obligations are met.</p>
                </div>

                <!-- Feature 2 -->
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-sky-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-balance-scale text-2xl text-[#0C4A6E]"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Avoid Penalties</h4>
                    <p class="text-gray-500 text-sm">Getting the figures wrong could mean paying more tax. We ensure accuracy to avoid late fees.</p>
                </div>

                <!-- Feature 3 -->
                <div class="text-center p-6">
                    <div class="w-16 h-16 bg-sky-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="fas fa-hand-holding-usd text-2xl text-[#0C4A6E]"></i>
                    </div>
                    <h4 class="text-lg font-bold text-gray-800 mb-2">Maximize Credits</h4>
                    <p class="text-gray-500 text-sm">We ensure you’re claiming all the GST credits you’re entitled to.</p>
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


