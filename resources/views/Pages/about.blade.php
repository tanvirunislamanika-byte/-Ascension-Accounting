@extends('layouts.app')
@section('title', 'About Us')
@section('app-content')

    <!-- Main Content -->


     <!-- Hero/Breadcrumb Section -->
    <section class="bg-gradient-to-r from-sky-50 to-white border-b border-sky-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5">
            <div class="flex items-center space-x-2 text-sm">
                <a href="#" class="text-sky-600 hover:text-sky-800 transition font-medium">Home</a>
                <i class="fas fa-chevron-right text-[10px] text-sky-300"></i>
                <span class="font-bold text-[#0C4A6E]">About Us</span>
            </div>
        </div>
    </section>

    <!-- Main About Us Section -->
    <section class="py-20 relative overflow-hidden">
        
        <!-- Background Decorative Elements -->
        <div class="absolute top-20 right-0 w-96 h-96 bg-sky-50 rounded-full blur-3xl opacity-60 -z-10"></div>
        <div class="absolute bottom-0 left-0 w-72 h-72 bg-sky-100 rounded-full blur-3xl opacity-40 -z-10"></div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- Top Content: Text & Image -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center mb-24">
                
                <!-- Left Content -->
                <div class="relative">
                    <span class="inline-block bg-sky-100 text-sky-700 text-sm font-bold px-4 py-2 rounded-full mb-6 uppercase tracking-wider">
                        About US
                    </span>
                    <h1 class="text-4xl md:text-5xl font-extrabold text-[#0C4A6E] mb-6 leading-tight">
                        We execute our ideas from the start to finish.
                    </h1>
                    
                    <div class="space-y-5 text-gray-600 leading-relaxed text-lg mb-8">
                        <p>
                            Our firm provides tailored solutions that meet the unique needs of each client, ensuring personalized attention and customized strategies. With a solid background in accounting and tax services, our firm brings a wealth of knowledge and experience, ensuring clients receive accurate and reliable advice.
                        </p>
                        <p class="text-[#0C4A6E] font-semibold text-xl border-l-4 border-sky-500 pl-4 py-2 bg-sky-50 rounded-r-lg">
                            Our firm prioritizes the client's interests, focusing on building long-term relationships based on trust and transparency. We stay up-to-date with the latest industry trends and technologies, offering innovative solutions that help clients streamline their processes and improve efficiency.
                        </p>
                    </div>

                    <!-- Stats Row -->
                    <div class="flex gap-8 pt-4">
                        <div>
                            <h4 class="text-3xl font-bold text-sky-600">10+</h4>
                            <p class="text-gray-500 text-sm">Years Experience</p>
                        </div>
                        <div>
                            <h4 class="text-3xl font-bold text-sky-600">500+</h4>
                            <p class="text-gray-500 text-sm">Happy Clients</p>
                        </div>
                    </div>
                </div>

                <!-- Right Image -->
                <div class="relative mx-auto w-full max-w-sm lg:max-w-none">
                    <!-- Decorative Shape: DEEP COLOR APPLIED HERE -->
                    <div class="absolute inset-0 translate-x-3 translate-y-3 sm:translate-x-5 sm:translate-y-5 bg-[#083344] rounded-2xl z-0"></div>
                    
                    <div class="relative z-10 overflow-hidden rounded-2xl shadow-2xl border-4 border-white bg-white aspect-[4/3]">
                        <!-- Professional Image -->
                        <img src="{{ asset('about_img.png') }}" 
                             alt="Professional Accounting Team" 
                             class="block w-full h-full object-cover">
                    </div>
                </div>
            </div>

            <!-- Bottom Content: Why Choose Us -->
            <div class="text-center mb-14">
                <h2 class="text-3xl md:text-4xl font-bold text-[#0C4A6E] mb-3">Why Choose Us</h2>
                <div class="w-24 h-1.5 bg-sky-500 rounded-full mx-auto mb-4"></div>
                <p class="text-lg text-sky-700 font-medium">Bringing accounting solutions and ideas</p>
            </div>

            <!-- Features Grid -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                
                <!-- Feature 1 -->
                <div class="group bg-white p-8 rounded-3xl shadow-sm hover:shadow-2xl transition-all duration-500 border border-sky-50 hover:border-sky-200 hover:-translate-y-3 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-sky-500 to-[#0C4A6E] opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-0"></div>
                    
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-sky-100 group-hover:bg-white rounded-full flex items-center justify-center mb-6 transition-colors duration-300">
                            <i class="fas fa-clock text-3xl text-sky-600 group-hover:text-sky-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-sky-900 group-hover:text-white mb-3 transition-colors duration-300">Always On Time</h3>
                        <p class="text-gray-500 group-hover:text-sky-100 transition-colors duration-300">We are committed to provide services Always on time.</p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="group bg-white p-8 rounded-3xl shadow-sm hover:shadow-2xl transition-all duration-500 border border-sky-50 hover:border-sky-200 hover:-translate-y-3 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-sky-500 to-[#0C4A6E] opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-0"></div>
                    
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-sky-100 group-hover:bg-white rounded-full flex items-center justify-center mb-6 transition-colors duration-300">
                            <i class="fas fa-file-signature text-3xl text-sky-600 group-hover:text-sky-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-sky-900 group-hover:text-white mb-3 transition-colors duration-300">Best Accounting Advice</h3>
                        <p class="text-gray-500 group-hover:text-sky-100 transition-colors duration-300">We are committed to provide you Accounting advices authorised by the ATO.</p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="group bg-white p-8 rounded-3xl shadow-sm hover:shadow-2xl transition-all duration-500 border border-sky-50 hover:border-sky-200 hover:-translate-y-3 relative overflow-hidden">
                    <div class="absolute inset-0 bg-gradient-to-br from-sky-500 to-[#0C4A6E] opacity-0 group-hover:opacity-100 transition-opacity duration-500 z-0"></div>
                    
                    <div class="relative z-10">
                        <div class="w-16 h-16 bg-sky-100 group-hover:bg-white rounded-full flex items-center justify-center mb-6 transition-colors duration-300">
                            <i class="fas fa-handshake text-3xl text-sky-600 group-hover:text-sky-600"></i>
                        </div>
                        <h3 class="text-xl font-bold text-sky-900 group-hover:text-white mb-3 transition-colors duration-300">Reliability</h3>
                        <p class="text-gray-500 group-hover:text-sky-100 transition-colors duration-300">You can rely on us for reliable service and Advice. That is our commitment to you.</p>
                    </div>
                </div>

            </div>

        </div>
    </section>
     <!-- CTA Section - Highlighted with Gradient Background -->
    <section class="relative bg-gradient-to-r from-sky-600 to-blue-700 py-20 overflow-hidden">
        
        <!-- Decorative Circles for Highlight Effect -->
        <div class="absolute top-0 left-0 w-40 h-40 bg-white opacity-10 rounded-full -translate-x-10 -translate-y-10"></div>
        <div class="absolute bottom-0 right-0 w-60 h-60 bg-white opacity-10 rounded-full translate-x-20 translate-y-20"></div>

        <div class="max-w-4xl mx-auto px-4 text-center relative z-10">
            
            <!-- Heading -->
            <h2 class="text-3xl md:text-5xl font-extrabold text-white mb-4 leading-tight drop-shadow-md">
                We are here to answer your questions 24/7
            </h2>
            
            <!-- Subheading -->
            <p class="text-lg md:text-xl text-sky-100 mb-10 font-medium">
                Need for accounting solution services
            </p>

            <!-- Contact Us Button -->
            <a href="#contact" class="inline-block bg-white text-sky-700 font-bold text-lg px-10 py-4 rounded-full 
                                       shadow-lg hover:bg-sky-50 hover:scale-105 transform transition-all duration-300 
                                       border-b-4 border-sky-200 hover:border-sky-100">
                Contact Us
            </a>
        
        </div>
    </section>
@endsection
    
