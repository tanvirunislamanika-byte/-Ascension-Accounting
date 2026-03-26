@extends('layouts.app')
@section('title', 'Contact Us')
@section('app-content')


 
     <!-- Hero Section -->
    <section class="relative h-80 w-full overflow-hidden">
        <!-- Corporate Business Image -->
        <img src="https://images.unsplash.com/photo-1486406146926-c627a92ad1ab?ixlib=rb-4.0.3&auto=format&fit=crop=w=1920&q=80" 
             alt="Corporate Office" 
             class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-[#0C4A6E]/70"></div>

        <div class="relative z-10 h-full flex flex-col justify-center items-center text-center px-4">
            <!-- Breadcrumb -->
            <div class="text-sm mb-4 bg-white/10 px-4 py-2 rounded-full backdrop-blur-sm">
                <a href="#" class="text-sky-200 hover:text-white transition">Home</a>
                <i class="fas fa-chevron-right text-xs mx-2 text-sky-300"></i>
                <span class="text-white font-medium">Company TAX Return (CTR)</span>
            </div>
            <!-- Title -->
            <h1 class="text-4xl md:text-6xl font-extrabold text-white uppercase tracking-wide drop-shadow-lg">
                Company TAX Return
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
                            <i class="fas fa-building text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-bold text-[#0C4A6E]">Company TAX Return (CTR)</h2>
                    </div>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        A carefully-prepared Company Tax Return will save you money and time and give you peace of mind.
                    </p>
                </div>
            </div>

            <!-- "Are You" Checklist Section -->
            <div class="bg-gradient-to-r from-sky-50 to-white rounded-3xl p-10 mb-16 border border-sky-100 shadow-sm">
                <h3 class="text-2xl font-bold text-[#0C4A6E] mb-8 text-center">Take the worry out of your company tax return</h3>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-center">
                    <div>
                        <h4 class="text-lg font-semibold text-gray-800 mb-4">Are You:</h4>
                        <ul class="space-y-3">
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-sky-500 mt-1 mr-3"></i>
                                <span class="text-gray-600">Confident that your company tax returns are prepared correctly?</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-sky-500 mt-1 mr-3"></i>
                                <span class="text-gray-600">Reducing risk to your company?</span>
                            </li>
                            <li class="flex items-start">
                                <i class="fas fa-check-circle text-sky-500 mt-1 mr-3"></i>
                                <span class="text-gray-600">Paying a minimum in tax to the ATO?</span>
                            </li>
                        </ul>
                    </div>
                    <div class="bg-white p-6 rounded-2xl shadow-md text-center border-b-4 border-sky-500">
                        <i class="fas fa-hand-point-right text-4xl text-[#0C4A6E] mb-3"></i>
                        <p class="text-gray-700 font-medium">
                            Maximize returns with the help of our dedicated experts.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Advantages Grid -->
            <div class="mb-16">
                <h3 class="text-2xl font-bold text-[#0C4A6E] mb-8 text-center">Advantages You Get From Us</h3>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    
                    <!-- Card 1: Confidence -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500 text-center">
                        <div class="w-14 h-14 bg-sky-100 rounded-full flex items-center justify-center mx-auto mb-5">
                            <i class="fas fa-shield-alt text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h4 class="text-xl font-bold text-sky-900 mb-3">Confidence</h4>
                        <p class="text-gray-600 text-sm">Knowing you minimized your company’s taxes AND remained legally compliant.</p>
                    </div>

                    <!-- Card 2: Flexibility -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500 text-center">
                        <div class="w-14 h-14 bg-sky-100 rounded-full flex items-center justify-center mx-auto mb-5">
                            <i class="fas fa-cogs text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h4 class="text-xl font-bold text-sky-900 mb-3">Flexibility</h4>
                        <p class="text-gray-600 text-sm">Choose the tax agent and accounting services you need, all in one place.</p>
                    </div>

                    <!-- Card 3: Technology -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500 text-center">
                        <div class="w-14 h-14 bg-sky-100 rounded-full flex items-center justify-center mx-auto mb-5">
                            <i class="fas fa-laptop-code text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h4 class="text-xl font-bold text-sky-900 mb-3">Technology</h4>
                        <p class="text-gray-600 text-sm">Contact experts via video, phone, or share documents securely on our client portal. No need to waste time on meetings!</p>
                    </div>

                </div>
            </div>

            <!-- Basics Section -->
            <div class="bg-white rounded-3xl shadow-xl p-10 md:p-12 mb-16 border border-sky-100">
                <div class="max-w-4xl mx-auto">
                    <h3 class="text-2xl font-bold text-[#0C4A6E] mb-6 text-center">Some Company Income TAX Return Basics</h3>
                    
                    <div class="space-y-5">
                        <p class="text-gray-600 leading-relaxed">
                            To help you avoid any unnecessary costs, our team ensures your returns are ATO-compliant. This is achieved by focusing on maximizing deductions, offsets, asset structures, business set-up options, and financial planning tools.
                        </p>

                        <ul class="space-y-4 mt-6">
                            <li class="flex items-start bg-sky-50 p-4 rounded-lg">
                                <i class="fas fa-asterisk text-sky-500 mt-1 mr-4 text-sm"></i>
                                <span class="text-gray-700"><strong>Mandatory Lodgment:</strong> Every registered Australian company must lodge a company tax return each year, even if you don’t expect to pay any income tax!</span>
                            </li>
                            <li class="flex items-start bg-sky-50 p-4 rounded-lg">
                                <i class="fas fa-asterisk text-sky-500 mt-1 mr-4 text-sm"></i>
                                <span class="text-gray-700"><strong>Specific to You:</strong> A company tax return is specific to your company.</span>
                            </li>
                            <li class="flex items-start bg-sky-50 p-4 rounded-lg">
                                <i class="fas fa-asterisk text-sky-500 mt-1 mr-4 text-sm"></i>
                                <span class="text-gray-700"><strong>Expert Help:</strong> Trained experts can help ensure your return is ATO-compliant and avoid ATO audits or penalties.</span>
                            </li>
                            <li class="flex items-start bg-sky-50 p-4 rounded-lg">
                                <i class="fas fa-asterisk text-sky-500 mt-1 mr-4 text-sm"></i>
                                <span class="text-gray-700"><strong>Minimize Taxes:</strong> It’s up to you and your tax agent to minimize the taxes your company pays; the ATO will not do that for you.</span>
                            </li>
                            <li class="flex items-start bg-sky-50 p-4 rounded-lg">
                                <i class="fas fa-asterisk text-sky-500 mt-1 mr-4 text-sm"></i>
                                <span class="text-gray-700"><strong>Separate Returns:</strong> As a company owner, you are required to lodge a return for your company AND lodge a separate individual tax return for yourself.</span>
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

