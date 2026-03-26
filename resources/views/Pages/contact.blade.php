@extends('layouts.app')
@section('title', 'Contact Us')
@section('app-content')


 
    <!-- Main Contact Section -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <!-- MODIFIED: Hero Header with Background Image -->
            <div class="relative h-72 md:h-80 w-full overflow-hidden rounded-3xl mb-16 shadow-xl">
                <!-- Background Image -->
                <img src="https://images.unsplash.com/photo-1423666639041-f56000c27a9a?ixlib=rb-4.0.3&auto=format&fit=crop&w=1200&q=80" 
                     alt="Office Background" 
                     class="absolute inset-0 w-full h-full object-cover">
                
                <!-- Overlay (Optional: for better text visibility) -->
                <div class="absolute inset-0 bg-[#0C4A6E]/60"></div>

                <!-- Content Container -->
                <div class="relative z-10 h-full flex items-center justify-center">
                    <!-- The "Line" or Banner Box -->
                    <div class="bg-[#0C4A6E] py-4 px-12 md:px-20 skew-x-[-10deg] shadow-2xl border-l-4 border-sky-400">
                        <h1 class="text-3xl md:text-5xl font-extrabold text-white uppercase tracking-wider skew-x-[10deg]">
                            Contact Us
                        </h1>
                    </div>
                </div>
            </div>
            <!-- END Hero Header -->

            <!-- Top Cards: Address, Email, Phone -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-16">
                
                <!-- Card 1: Office Address -->
                <div class="bg-white p-8 rounded-2xl shadow-lg border-t-4 border-[#0C4A6E] hover:shadow-xl transition duration-300 text-center">
                    <div class="w-16 h-16 bg-sky-100 rounded-full flex items-center justify-center mx-auto mb-5">
                        <i class="fas fa-map-marker-alt text-3xl text-[#0C4A6E]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-sky-900 mb-3">Office Address</h3>
                    <p class="text-gray-600 leading-relaxed">18 Hillcrest Street<br>Wiley Park NSW 2195<br>Australia</p>
                </div>

                <!-- Card 2: Email Address -->
                <div class="bg-white p-8 rounded-2xl shadow-lg border-t-4 border-[#0C4A6E] hover:shadow-xl transition duration-300 text-center">
                    <div class="w-16 h-16 bg-sky-100 rounded-full flex items-center justify-center mx-auto mb-5">
                        <i class="fas fa-envelope text-3xl text-[#0C4A6E]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-sky-900 mb-3">Email Address</h3>
                    <p class="text-gray-600">
                        <a href="mailto:info@ascension-accounting.com.au" class="hover:text-sky-600 transition">
                            info@ascension-accounting.com.au
                        </a>
                    </p>
                </div>

                <!-- Card 3: Phone Number -->
                <div class="bg-white p-8 rounded-2xl shadow-lg border-t-4 border-[#0C4A6E] hover:shadow-xl transition duration-300 text-center">
                    <div class="w-16 h-16 bg-sky-100 rounded-full flex items-center justify-center mx-auto mb-5">
                        <i class="fas fa-phone-alt text-3xl text-[#0C4A6E]"></i>
                    </div>
                    <h3 class="text-xl font-bold text-sky-900 mb-3">Phone Number</h3>
                    <p class="text-gray-600">
                        <a href="tel:0497823363" class="hover:text-sky-600 transition font-semibold">
                            0497823363
                        </a>
                    </p>
                </div>

            </div>

            <!-- Middle Section: Contact Form -->
            <div class="bg-white p-8 md:p-12 rounded-3xl shadow-xl mb-16 border border-sky-100">
                <div class="text-center mb-10">
                    <h2 class="text-3xl font-bold text-[#0C4A6E]">Contact Us Today</h2>
                    <p class="text-gray-500 mt-2">Fill out the form below and we will get back to you shortly.</p>
                </div>

                <form action="#" method="POST" class="max-w-4xl mx-auto">
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        
                        <!-- Full Name -->
                        <div>
                            <label class="block text-sky-800 font-medium mb-2">Full Name</label>
                            <input type="text" placeholder="John Doe" 
                                   class="w-full px-5 py-3 border border-sky-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-400 transition">
                        </div>

                        <!-- Email -->
                        <div>
                            <label class="block text-sky-800 font-medium mb-2">Email</label>
                            <input type="email" placeholder="john@example.com" 
                                   class="w-full px-5 py-3 border border-sky-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-400 transition">
                        </div>

                        <!-- Phone Number -->
                        <div>
                            <label class="block text-sky-800 font-medium mb-2">Phone Number</label>
                            <input type="tel" placeholder="+61 400 000 000" 
                                   class="w-full px-5 py-3 border border-sky-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-400 transition">
                        </div>

                        <!-- Annual Sales Figure -->
                        <div>
                            <label class="block text-sky-800 font-medium mb-2">Annual Sales Figure</label>
                            <input type="text" placeholder="$100,000 - $500,000" 
                                   class="w-full px-5 py-3 border border-sky-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-400 transition">
                        </div>

                        <!-- Number of Employees -->
                        <div class="md:col-span-2">
                            <label class="block text-sky-800 font-medium mb-2">Number of Employees</label>
                            <input type="text" placeholder="e.g. 10-20" 
                                   class="w-full px-5 py-3 border border-sky-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-400 transition">
                        </div>

                        <!-- Message -->
                        <div class="md:col-span-2">
                            <label class="block text-sky-800 font-medium mb-2">Message</label>
                            <textarea rows="4" placeholder="Write your message here..." 
                                      class="w-full px-5 py-3 border border-sky-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-sky-400 transition resize-none"></textarea>
                        </div>

                    </div>

                    <!-- Submit Button -->
                    <div class="mt-8 text-center">
                        <button type="submit" 
                                class="bg-[#0C4A6E] text-white font-bold px-12 py-4 rounded-full hover:bg-sky-700 transition duration-300 shadow-lg hover:shadow-xl transform hover:-translate-y-1">
                            Submit Request
                        </button>
                    </div>
                </form>
            </div>

            <!-- Bottom Section: Google Map -->
            <div class="rounded-3xl overflow-hidden shadow-xl border-4 border-white">
                <iframe 
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3313.5782953526696!2d151.04721531521083!3d-33.91738498064389!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x6b12b9c5f8e9e5c7%3A0x505726c5f8e9e5c7!2sWiley%20Park%20NSW%202195%2C%20Australia!5e0!3m2!1sen!2sus!4v1623456789012!5m2!1sen!2sus" 
                    width="100%" 
                    height="450" 
                    style="border:0;" 
                    allowfullscreen="" 
                    loading="lazy" 
                    referrerpolicy="no-referrer-when-downgrade"
                    class="grayscale hover:grayscale-0 transition duration-500">
                </iframe>
            </div>

        </div>
    </section>





@endsection

