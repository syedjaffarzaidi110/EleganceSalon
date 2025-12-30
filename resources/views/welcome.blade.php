<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Elegance Salon | Luxury Beauty Experience</title>
    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,600&display=swap" rel="stylesheet" />
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-luxury-black text-gray-100 font-sans">
    
    <!-- Navigation -->
    <nav x-data="{ open: false }" class="absolute w-full z-50 bg-transparent transition-all duration-300" :class="{ 'bg-luxury-black/90 shadow-lg': open }">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex-shrink-0 flex items-center">
                    <a href="#" class="font-serif text-3xl text-gold-500 font-bold tracking-widest">ELEGANCE</a>
                </div>
                <div class="hidden md:flex space-x-8 items-center">
                    <a href="#home" class="text-gold-100 hover:text-white transition uppercase text-sm tracking-wide">Home</a>
                    <a href="#about" class="text-gold-100 hover:text-white transition uppercase text-sm tracking-wide">About</a>
                    <a href="#services" class="text-gold-100 hover:text-white transition uppercase text-sm tracking-wide">Services</a>
                    <a href="#contact" class="text-gold-100 hover:text-white transition uppercase text-sm tracking-wide">Contact</a>
                    
                    @if (Route::has('login'))
                        <div class="ml-4 flex items-center space-x-4">
                            @auth
                                <a href="{{ url('/dashboard') }}" class="px-4 py-2 border border-gold-500 text-gold-500 hover:bg-gold-500 hover:text-black transition uppercase text-xs tracking-widest font-bold">Dashboard</a>
                            @else
                                <a href="{{ route('login') }}" class="text-gold-100 hover:text-white transition uppercase text-sm tracking-wide">Login</a>
                                @if (Route::has('register'))
                                    <a href="{{ route('register') }}" class="px-4 py-2 bg-gold-600 hover:bg-gold-500 text-black transition uppercase text-xs tracking-widest font-bold">Register</a>
                                @endif
                            @endauth
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <div id="home" class="relative bg-luxury-black h-screen flex items-center justify-center overflow-hidden">
        <div class="absolute inset-0 opacity-40 bg-[url('https://images.unsplash.com/photo-1560066984-138dadb4c035?ixlib=rb-4.0.3&auto=format&fit=crop&w=1920&q=80')] bg-cover bg-center"></div>
        <div class="absolute inset-0 bg-gradient-to-t from-luxury-black via-transparent to-luxury-black/60"></div>
        
        <div class="relative z-10 text-center px-4">
            <h2 class="text-gold-300 uppercase tracking-[0.3em] text-sm mb-4 animate-fade-in-up">Welcome to Elegance</h2>
            <h1 class="font-serif text-5xl md:text-7xl lg:text-8xl text-white mb-8 leading-tight animate-fade-in-up delay-100">
                Redefine Your <br><span class="text-gold-500">Beauty</span>
            </h1>
            <p class="text-gray-300 max-w-2xl mx-auto mb-10 text-lg font-light animate-fade-in-up delay-200">
                Experience premium styling, exquisite treatments, and a relaxing atmosphere designed just for you.
            </p>
            <div class="flex flex-col md:flex-row gap-4 justify-center animate-fade-in-up delay-300">
                <a href="{{ route('booking.index') }}" class="px-8 py-4 bg-gold-600 hover:bg-gold-500 text-black uppercase tracking-widest font-bold transition duration-300">
                    Book Appointment
                </a>
                <a href="#contact" class="px-8 py-4 border border-white hover:bg-white hover:text-black text-white uppercase tracking-widest font-bold transition duration-300">
                    Contact Us
                </a>
            </div>
        </div>
    </div>

    <!-- About Section -->
    <section id="about" class="py-24 bg-luxury-dark relative">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-16 items-center">
                <div class="relative">
                    <div class="absolute -top-4 -left-4 w-24 h-24 border-t-2 border-l-2 border-gold-500"></div>
                    <img src="https://images.unsplash.com/photo-1633681926022-84c23e8cb2d6?ixlib=rb-4.0.3&auto=format&fit=crop&w=800&q=80" alt="Interior" class="w-full h-auto grayscale hover:grayscale-0 transition duration-700">
                    <div class="absolute -bottom-4 -right-4 w-24 h-24 border-b-2 border-r-2 border-gold-500"></div>
                </div>
                <div>
                    <h2 class="font-serif text-4xl text-white mb-6">Experience <span class="text-gold-500 italic">Luxury</span></h2>
                    <p class="text-gray-400 mb-6 leading-relaxed">
                        At Elegance Salon, we believe that beauty is an art form. Our team of expert stylists and therapists are dedicated to providing you with a personalized experience that enhances your natural beauty. 
                    </p>
                    <p class="text-gray-400 mb-8 leading-relaxed">
                        From precision haircuts to rejuvenating spa treatments, every detail is curated to ensure your utmost comfort and satisfaction. Step into our sanctuary and leave the world behind.
                    </p>
                    <a href="#" class="text-gold-400 border-b border-gold-400 pb-1 hover:text-white hover:border-white transition">Read Our Story</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Services Preview -->
    <section id="services" class="py-24 bg-luxury-black">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h3 class="text-gold-500 uppercase tracking-widest text-sm mb-2">What We Offer</h3>
                <h2 class="font-serif text-4xl text-white">Our Signature Services</h2>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                <!-- Service 1 -->
                <div class="group bg-luxury-dark p-8 hover:bg-zinc-900 transition duration-300 border border-zinc-800 hover:border-gold-900">
                    <div class="w-12 h-12 bg-zinc-800 rounded-full flex items-center justify-center mb-6 group-hover:bg-gold-600 transition">
                        <svg class="w-6 h-6 text-gold-500 group-hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M刀3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path></svg>
                    </div>
                    <h3 class="font-serif text-2xl text-white mb-4">Hair Styling</h3>
                    <p class="text-gray-400 mb-6 font-light">Precision cuts, custom coloring, and expert styling tailored to your unique look.</p>
                    <a href="#" class="text-gold-600 group-hover:text-gold-400 uppercase text-xs tracking-widest font-bold">View Prices</a>
                </div>

                <!-- Service 2 -->
                <div class="group bg-luxury-dark p-8 hover:bg-zinc-900 transition duration-300 border border-zinc-800 hover:border-gold-900">
                    <div class="w-12 h-12 bg-zinc-800 rounded-full flex items-center justify-center mb-6 group-hover:bg-gold-600 transition">
                         <svg class="w-6 h-6 text-gold-500 group-hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h3 class="font-serif text-2xl text-white mb-4">Spa Treatments</h3>
                    <p class="text-gray-400 mb-6 font-light">Rejuvenating facials, massages, and body treatments using premium organic products.</p>
                    <a href="#" class="text-gold-600 group-hover:text-gold-400 uppercase text-xs tracking-widest font-bold">View Prices</a>
                </div>

                <!-- Service 3 -->
                <div class="group bg-luxury-dark p-8 hover:bg-zinc-900 transition duration-300 border border-zinc-800 hover:border-gold-900">
                   <div class="w-12 h-12 bg-zinc-800 rounded-full flex items-center justify-center mb-6 group-hover:bg-gold-600 transition">
                         <svg class="w-6 h-6 text-gold-500 group-hover:text-black" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path></svg>
                    </div>
                    <h3 class="font-serif text-2xl text-white mb-4">Nail Artistry</h3>
                    <p class="text-gray-400 mb-6 font-light">Manicures, pedicures, and custom nail art designs that make a statement.</p>
                    <a href="#" class="text-gold-600 group-hover:text-gold-400 uppercase text-xs tracking-widest font-bold">View Prices</a>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer id="contact" class="bg-black py-12 border-t border-zinc-900">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 text-center md:text-left">
                <div class="col-span-1 md:col-span-1">
                    <a href="#" class="font-serif text-2xl text-gold-500 font-bold tracking-widest">ELEGANCE</a>
                    <p class="text-gray-500 mt-4 text-sm leading-relaxed">
                        Where luxury meets expertise. <br>Your beauty journey starts here.
                    </p>
                </div>
                <div>
                    <h4 class="text-white uppercase tracking-widest text-sm font-bold mb-6">Contact</h4>
                    <p class="text-gray-500 text-sm mb-2">123 Luxury Lane, Cityville</p>
                    <p class="text-gray-500 text-sm mb-2">+1 (555) 123-4567</p>
                    <p class="text-gray-500 text-sm">hello@elegancesalon.com</p>
                </div>
                <div>
                    <h4 class="text-white uppercase tracking-widest text-sm font-bold mb-6">Hours</h4>
                    <p class="text-gray-500 text-sm mb-2">Mon - Fri: 9am - 8pm</p>
                    <p class="text-gray-500 text-sm mb-2">Saturday: 10am - 6pm</p>
                    <p class="text-gray-500 text-sm">Sunday: Closed</p>
                </div>
                <div>
                     <h4 class="text-white uppercase tracking-widest text-sm font-bold mb-6">Social</h4>
                     <div class="flex justify-center md:justify-start space-x-4">
                         <a href="#" class="text-gray-500 hover:text-gold-500 transition">IG</a>
                         <a href="#" class="text-gray-500 hover:text-gold-500 transition">FB</a>
                         <a href="#" class="text-gray-500 hover:text-gold-500 transition">TW</a>
                     </div>
                </div>
            </div>
            <div class="mt-12 pt-8 border-t border-zinc-900 text-center text-gray-600 text-xs uppercase tracking-wider">
                &copy; {{ date('Y') }} Elegance Salon. All rights reserved.
            </div>
        </div>
    </footer>
</body>
</html>
