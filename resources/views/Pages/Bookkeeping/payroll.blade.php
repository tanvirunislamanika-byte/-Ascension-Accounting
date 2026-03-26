@extends('layouts.app')
@section('title', 'Contact Us')
@section('app-content')


  <!-- Hero Section with NEW Modern Image -->
    <section class="relative h-96 w-full overflow-hidden">
        <!-- Modern Digital Finance/Payroll Image -->
        <img src="https://images.unsplash.com/photo-1551288049-bebda4e38f71?ixlib=rb-4.0.3&auto=format&fit=crop=w=1920&q=80" 
             alt="Digital Payroll Management" 
             class="absolute inset-0 w-full h-full object-cover">
        <div class="absolute inset-0 bg-[#0C4A6E]/60"></div>

        <div class="relative z-10 h-full flex flex-col justify-center items-center text-center px-4">
            <!-- Breadcrumb -->
            <div class="text-sm mb-4 bg-white/10 px-4 py-2 rounded-full backdrop-blur-sm">
                <a href="#" class="text-sky-100 hover:text-white transition">Home</a>
                <i class="fas fa-chevron-right text-xs mx-2 text-sky-200"></i>
                <span class="text-white font-medium">Payroll Management And Superannuation</span>
            </div>
            <!-- Title -->
            <h1 class="text-4xl md:text-6xl font-extrabold text-white uppercase tracking-wide drop-shadow-lg">
                Payroll & Superannuation
            </h1>
            <p class="text-sky-50 mt-4 text-xl max-w-2xl font-light">
                Streamline your payroll processes and ensure ATO compliance.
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
                            <i class="fas fa-wallet text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h2 class="text-2xl md:text-3xl font-bold text-[#0C4A6E]">Payroll Management And Superannuation</h2>
                    </div>
                    <p class="text-gray-700 text-lg leading-relaxed">
                        Ascension Accounting offers a comprehensive range of services to all our clients. We are an accounting firm based in Sydney, Australia serving clients in Australia.
                    </p>
                </div>
            </div>

            <!-- Key Services Grid: STP & SBSCH -->
            <div class="mb-16">
                <h3 class="text-2xl font-bold text-[#0C4A6E] mb-8 text-center">Our Key Services</h3>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    
                    <!-- Card 1: Single Touch Payroll (STP) -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500">
                        <div class="w-14 h-14 bg-sky-100 rounded-lg flex items-center justify-center mb-5">
                            <i class="fas fa-broadcast-tower text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h4 class="text-xl font-bold text-sky-900 mb-3">Single Touch Payroll (STP)</h4>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            The introduction of STP provides a great incentive for organizations to improve internal processes and review their payroll software for a more compliant reporting model. Greater efficiency through better digital payroll processes and solutions can only be better for your business.
                        </p>
                    </div>

                    <!-- Card 2: Small Business Superannuation Clearing House -->
                    <div class="bg-white p-8 rounded-2xl shadow-lg hover:shadow-2xl transition duration-300 border-t-4 border-sky-500">
                        <div class="w-14 h-14 bg-sky-100 rounded-lg flex items-center justify-center mb-5">
                            <i class="fas fa-people-carry text-2xl text-[#0C4A6E]"></i>
                        </div>
                        <h4 class="text-xl font-bold text-sky-900 mb-3">Small Business Superannuation Clearing House (SBSCH)</h4>
                        <p class="text-gray-600 text-sm leading-relaxed">
                            A service you can use to make super guarantee (SG) contributions. Eligible businesses are those with 19 or fewer employees or an annual aggregated turnover of less than $10 million.
                        </p>
                    </div>

                </div>
            </div>

            <!-- Benefits Section (Process) -->
            <div class="bg-gradient-to-br from-sky-50 to-white rounded-3xl p-10 md:p-16 mb-16 border border-sky-100">
                <div class="max-w-4xl mx-auto">
                    <h3 class="text-2xl font-bold text-[#0C4A6E] mb-8 text-center">Streamlining Your Process</h3>
                    
                    <div class="space-y-6">
                        <!-- Info Block 1 -->
                        <div class="flex items-start bg-white p-5 rounded-xl shadow-sm">
                            <div class="flex-shrink-0 w-10 h-10 bg-[#0C4A6E] text-white rounded-full flex items-center justify-center font-bold mr-4 shadow-md">
                                <i class="fas fa-cogs"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 mb-1">Automation & Efficiency</h4>
                                <p class="text-gray-600 text-sm">These programs help you automate many processes and keep track of all your employee data, from setting up timesheets to setting up payments.</p>
                            </div>
                        </div>

                        <!-- Info Block 2 -->
                        <div class="flex items-start bg-white p-5 rounded-xl shadow-sm">
                            <div class="flex-shrink-0 w-10 h-10 bg-[#0C4A6E] text-white rounded-full flex items-center justify-center font-bold mr-4 shadow-md">
                                <i class="fas fa-balance-scale"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 mb-1">ATO Compliance</h4>
                                <p class="text-gray-600 text-sm">Ensure you’re compliant with taxation laws and the Australian Tax Office (ATO). Provide accurate payslips and monitor your company’s compliance with state and federal regulations.</p>
                            </div>
                        </div>

                        <!-- Info Block 3 -->
                        <div class="flex items-start bg-white p-5 rounded-xl shadow-sm">
                            <div class="flex-shrink-0 w-10 h-10 bg-[#0C4A6E] text-white rounded-full flex items-center justify-center font-bold mr-4 shadow-md">
                                <i class="fas fa-smile"></i>
                            </div>
                            <div>
                                <h4 class="text-lg font-bold text-gray-800 mb-1">Employee Satisfaction</h4>
                                <p class="text-gray-600 text-sm">Payroll plays a crucial role in maintaining employee satisfaction and retention. Timely transmission of wages is crucial for employees to manage their daily lives.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Superannuation & Tax Details -->
            <div class="bg-white rounded-3xl shadow-xl p-10 md:p-12 mb-16 border border-sky-100">
                <div class="max-w-4xl mx-auto">
                    <h3 class="text-2xl font-bold text-[#0C4A6E] mb-6 text-center">Superannuation & Tax Obligations</h3>
                    
                    <div class="space-y-5">
                        <p class="text-gray-600 leading-relaxed">
                            When it comes to superannuation, you should be aware of the tax requirements. A payroll tax exemption can be granted for up to four years, depending on the number of assets in the fund. However, if your company has no assets in the fund, you’ll have to pay payroll tax when you resume your contributions.
                        </p>

                        <ul class="space-y-4 mt-6">
                            <li class="flex items-start bg-sky-50 p-4 rounded-lg">
                                <i class="fas fa-check-circle text-sky-500 mt-1 mr-4"></i>
                                <span class="text-gray-700">Track employee super contributions and meet minimum super guarantee requirements.</span>
                            </li>
                            <li class="flex items-start bg-sky-50 p-4 rounded-lg">
                                <i class="fas fa-check-circle text-sky-500 mt-1 mr-4"></i>
                                <span class="text-gray-700">Use payroll software to calculate benefits and maintain compliance.</span>
                            </li>
                            <li class="flex items-start bg-sky-50 p-4 rounded-lg">
                                <i class="fas fa-check-circle text-sky-500 mt-1 mr-4"></i>
                                <span class="text-gray-700">Improve employee engagement through efficient superannuation management.</span>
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
                        Get Started Today
                    </a>
                </div>
            </div>

        </div>
    </section>
   



@endsection

