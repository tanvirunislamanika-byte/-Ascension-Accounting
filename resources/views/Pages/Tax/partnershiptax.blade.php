@extends('layouts.app')
@section('title', 'Contact Us')
@section('app-content')

<!-- Hero Section with NEW Modern Partnership Image -->
    <section class="relative h-80 w-full overflow-hidden">
        <!-- Modern Business Partnership Image -->
        <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32e7?ixlib=rb-4.0.3&auto=format&fit=crop=w=1920&q=80" 
             alt="Business Partnership Discussion" 
             class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-[#0C4A6E]/70"></div>

        <div class="relative z-10 h-full flex flex-col justify-center items-center text-center px-4">
            <!-- Breadcrumb -->
            <div class="text-sm mb-4 bg-white/10 px-4 py-2 rounded-full backdrop-blur-sm">
                <a href="#" class="text-sky-200 hover:text-white transition">Home</a>
                <i class="fas fa-chevron-right text-xs mx-2 text-sky-300"></i>
                <span class="text-white font-medium">Partnership TAX Return (PTR)</span>
            </div>
            <!-- Title -->
            <h1 class="text-4xl md:text-6xl font-extrabold text-white uppercase tracking-wide drop-shadow-lg">
                Partnership TAX Return
            </h1>
            <p class="text-sky-100 mt-4 text-lg max-w-2xl">
                Ascension Accounting offers a comprehensive range of services to all our clients.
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
                            <i class="fas fa-handshake text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-bold text-[#0C4A6E]">Partnership TAX Return (PTR)</h2>
                    </div>
                    <p class="text-gray-700 text-lg leading-relaxed mb-4">
                        Every partnership must lodge a partnership tax return at the end of each tax year. The Ascension Accounting team will help you ensure ATO-compliant lodgement of partnership tax returns, helping to avoid ATO complications while providing personalized advice to reduce tax expenses.
                    </p>
                    <p class="text-gray-600 text-base leading-relaxed">
                        Partnership tax returns are one of the obligations your business needs to meet each year. With Ascension Accounting, you can be confident that these are lodged correctly and on time.
                    </p>
                </div>
            </div>

            <!-- Key Requirements Grid -->
            <div class="mb-16">
                <h3 class="text-2xl font-bold text-[#0C4A6E] mb-8 text-center">Key Filing Requirements</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <!-- Card 1: Filing Criteria -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500">
                        <div class="w-14 h-14 bg-sky-100 rounded-lg flex items-center justify-center mb-5">
                            <i class="fas fa-file-contract text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h4 class="text-xl font-bold text-sky-900 mb-3">Who Needs to File?</h4>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            Your partnership will have to file a Partnership Tax Return if you have two or more partners. If you have a single-member corporation, you will file a partnership tax return and Schedule C. A partnership tax return must detail all income, expenses, and capital gains.
                        </p>
                    </div>

                    <!-- Card 2: Deadlines -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500">
                        <div class="w-14 h-14 bg-sky-100 rounded-lg flex items-center justify-center mb-5">
                            <i class="fas fa-calendar-alt text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h4 class="text-xl font-bold text-sky-900 mb-3">Annual Deadlines</h4>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            A partnership has to file a tax return every year to show profits and losses. A partnership can have several different tax filing deadlines. For example, the due date is typically from May to October, requiring a combined return for all partners.
                        </p>
                    </div>

                </div>
            </div>

            <!-- Detailed Process & Complexities -->
            <div class="bg-gradient-to-br from-sky-50 to-white rounded-3xl p-10 md:p-16 mb-16 border border-sky-100 shadow-sm">
                <div class="max-w-4xl mx-auto">
                    <h3 class="text-2xl font-bold text-[#0C4A6E] mb-8 text-center">Understanding the Complexities</h3>
                    
                    <div class="space-y-6">
                        <!-- Info Block 1 -->
                        <div class="flex items-start bg-white p-5 rounded-xl shadow-sm">
                            <div class="flex-shrink-0 w-10 h-10 bg-[#0C4A6E] text-white rounded-full flex items-center justify-center font-bold mr-4 shadow-md">
                                <i class="fas fa-users"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 mb-1">Profit & Loss Distribution</h4>
                                <p class="text-gray-600 text-sm">Each partner pays income tax on their share of the profit. It is important to report the profits and losses of the partnership in your individual income tax return. A balance sheet for every partner helps understand exactly how much income and expenses have been generated.</p>
                            </div>
                        </div>

                        <!-- Info Block 2 -->
                        <div class="flex items-start bg-white p-5 rounded-xl shadow-sm">
                            <div class="flex-shrink-0 w-10 h-10 bg-[#0C4A6E] text-white rounded-full flex items-center justify-center font-bold mr-4 shadow-md">
                                <i class="fas fa-project-diagram"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 mb-1">The K-1 Form (Schedule 10)</h4>
                                <p class="text-gray-600 text-sm">The K-1 form contains details about the ordinary business overalls. It is required to report all income and losses of each partner. It also asks questions about the business and includes information about the general partner if there is one.</p>
                            </div>
                        </div>

                        <!-- Info Block 3 -->
                        <div class="flex items-start bg-white p-5 rounded-xl shadow-sm">
                            <div class="flex-shrink-0 w-10 h-10 bg-[#0C4A6E] text-white rounded-full flex items-center justify-center font-bold mr-4 shadow-md">
                                <i class="fas fa-receipt"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 mb-1">GST Registration</h4>
                                <p class="text-gray-600 text-sm">Partnerships must register for GST if their annual turnover is $75k or more. A registered tax accountant will help you file a partnership tax return and legally minimize your liability.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Important Note Section -->
            <div class="bg-white border-l-4 border-yellow-500 p-6 rounded-r-lg shadow-md mb-16 flex items-start">
                <div class="text-yellow-500 text-2xl mr-4">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div>
                    <h4 class="font-bold text-gray-800 mb-1">Important Note for Partners</h4>
                    <p class="text-gray-600 text-sm">
                        If the partners do not meet their tax obligations, they will need to file individual self-assessment returns. The ATO requires separate personal income tax returns for compliance. Let our consultants help you navigate these requirements seamlessly.
                    </p>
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

