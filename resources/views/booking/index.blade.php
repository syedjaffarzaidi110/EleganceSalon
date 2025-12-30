<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Book an Appointment | Elegance Salon</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-luxury-black text-gray-100 font-sans min-h-screen flex flex-col">

    <!-- Header -->
    <header class="bg-black/50 border-b border-zinc-800 py-4">
        <div class="max-w-4xl mx-auto px-4 flex justify-between items-center">
            <a href="/" class="font-serif text-2xl text-gold-500 font-bold tracking-widest">ELEGANCE</a>
            @if(isset($step) && $step > 1)
                <a href="{{ route('booking.restart') }}" class="text-xs text-gray-500 hover:text-white uppercase tracking-wide">Start Over</a>
            @endif
        </div>
    </header>

    <main class="flex-grow flex items-center justify-center py-12 px-4">
        <div class="w-full max-w-4xl">
            
            <!-- Progress Bar -->
            <div class="mb-8">
                <div class="flex items-center justify-between text-xs uppercase tracking-widest text-gray-500 mb-2">
                    <span class="{{ $step >= 1 ? 'text-gold-500' : '' }}">Service</span>
                    <span class="{{ $step >= 2 ? 'text-gold-500' : '' }}">Staff</span>
                    <span class="{{ $step >= 3 ? 'text-gold-500' : '' }}">Date & Time</span>
                    <span class="{{ $step >= 4 ? 'text-gold-500' : '' }}">Details</span>
                </div>
                <div class="h-1 w-full bg-zinc-800 rounded-full overflow-hidden">
                    <div class="h-full bg-gold-600 transition-all duration-500" style="width: {{ ($step / 4) * 100 }}%"></div>
                </div>
            </div>

            <!-- Content Container -->
            <div class="bg-zinc-900 border border-zinc-800 rounded-lg shadow-2xl overflow-hidden p-6 md:p-8">
                
                @if($errors->any())
                    <div class="mb-6 bg-red-900/20 border border-red-900 text-red-400 p-4 rounded text-sm">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Step 1: Services -->
                @if($step == 1)
                    <h2 class="font-serif text-3xl text-white mb-6 text-center">Select a Service</h2>
                    <form action="{{ route('booking.step1') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            @foreach($services as $s)
                            <label class="cursor-pointer group">
                                <input type="radio" name="service_id" value="{{ $s->id }}" class="peer sr-only" required>
                                <div class="p-6 border border-zinc-700 rounded-lg hover:border-gold-500 hover:bg-zinc-800 peer-checked:border-gold-500 peer-checked:bg-zinc-800 transition">
                                    <h3 class="font-serif text-xl text-gold-100 group-hover:text-gold-500">{{ $s->name }}</h3>
                                    <div class="flex justify-between items-center mt-2 text-gray-400 text-sm">
                                        <span>{{ $s->duration_minutes }} mins</span>
                                        <span class="text-white font-bold">${{ number_format($s->price, 2) }}</span>
                                    </div>
                                    <p class="mt-2 text-gray-500 text-xs">{{ Str::limit($s->description, 60) }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>
                        <div class="mt-8 flex justify-center">
                            <button type="submit" class="px-8 py-3 bg-gold-600 hover:bg-gold-500 text-black font-bold uppercase tracking-widest transition">
                                Next Step
                            </button>
                        </div>
                    </form>
                @endif

                <!-- Step 2: Staff -->
                @if($step == 2)
                    <h2 class="font-serif text-3xl text-white mb-2 text-center">Select a Stylist</h2>
                    <p class="text-gray-400 text-center mb-8 text-sm">For {{ $service->name }}</p>
                    <form action="{{ route('booking.step2') }}" method="POST">
                        @csrf
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            @foreach($staff as $member)
                            <label class="cursor-pointer group text-center">
                                <input type="radio" name="staff_id" value="{{ $member->id }}" class="peer sr-only" required>
                                <div class="p-6 border border-zinc-700 rounded-lg hover:border-gold-500 hover:bg-zinc-800 peer-checked:border-gold-500 peer-checked:bg-zinc-800 transition flex flex-col items-center">
                                    <div class="w-20 h-20 rounded-full overflow-hidden mb-4 border-2 border-zinc-600 group-hover:border-gold-500 peer-checked:border-gold-500">
                                        <img src="{{ $member->user->avatar ?? 'https://ui-avatars.com/api/?name='.urlencode($member->user->name) }}" alt="{{ $member->user->name }}" class="w-full h-full object-cover">
                                    </div>
                                    <h3 class="font-serif text-lg text-white">{{ $member->user->name }}</h3>
                                    <p class="text-xs text-gold-500 uppercase tracking-wide mt-1">{{ $member->specialization }}</p>
                                </div>
                            </label>
                            @endforeach
                        </div>
                        <div class="mt-8 flex justify-center">
                            <button type="submit" class="px-8 py-3 bg-gold-600 hover:bg-gold-500 text-black font-bold uppercase tracking-widest transition">
                                Next Step
                            </button>
                        </div>
                    </form>
                @endif

                <!-- Step 3: Date & Time -->
                @if($step == 3)
                    <h2 class="font-serif text-3xl text-white mb-2 text-center">Choose a Time</h2>
                    <p class="text-gray-400 text-center mb-8 text-sm">With {{ $staff->user->name }}</p>
                    <form action="{{ route('booking.step3') }}" method="POST" class="max-w-md mx-auto">
                        @csrf
                        <div class="mb-6">
                            <label class="block text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Date</label>
                            <input type="date" name="date" class="w-full bg-zinc-800 border-zinc-700 text-white focus:border-gold-500 focus:ring-gold-500 rounded px-4 py-3" min="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="mb-8">
                            <label class="block text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Time</label>
                            <select name="time" class="w-full bg-zinc-800 border-zinc-700 text-white focus:border-gold-500 focus:ring-gold-500 rounded px-4 py-3" required>
                                <option value="">Select a time slot</option>
                                <option value="09:00">09:00 AM</option>
                                <option value="10:00">10:00 AM</option>
                                <option value="11:00">11:00 AM</option>
                                <option value="13:00">01:00 PM</option>
                                <option value="14:00">02:00 PM</option>
                                <option value="15:00">03:00 PM</option>
                                <option value="16:00">04:00 PM</option>
                            </select>
                        </div>
                        <div class="flex justify-center">
                            <button type="submit" class="px-8 py-3 bg-gold-600 hover:bg-gold-500 text-black font-bold uppercase tracking-widest transition">
                                Continue
                            </button>
                        </div>
                    </form>
                @endif

                <!-- Step 4: Details -->
                @if($step == 4)
                    <h2 class="font-serif text-3xl text-white mb-6 text-center">Confirm Details</h2>
                    
                    <div class="bg-zinc-800 p-4 rounded mb-8 text-sm text-gray-300 grid grid-cols-2 gap-4">
                        <div>
                            <span class="block text-xs uppercase text-gray-500">Service</span>
                            <span class="text-white font-semibold">{{ $service->name }}</span>
                        </div>
                        <div>
                            <span class="block text-xs uppercase text-gray-500">Price</span>
                            <span class="text-white font-semibold">${{ number_format($service->price, 2) }}</span>
                        </div>
                        <div>
                            <span class="block text-xs uppercase text-gray-500">Staff</span>
                            <span class="text-white font-semibold">{{ $staff->user->name }}</span>
                        </div>
                        <div>
                            <span class="block text-xs uppercase text-gray-500">Date/Time</span>
                            <span class="text-white font-semibold">{{ $data['appointment_time'] }}</span>
                        </div>
                    </div>

                    <form action="{{ route('booking.step4') }}" method="POST" class="max-w-md mx-auto">
                        @csrf
                        <div class="mb-4">
                            <label class="block text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Your Name</label>
                            <input type="text" name="name" class="w-full bg-zinc-800 border-zinc-700 text-white focus:border-gold-500 focus:ring-gold-500 rounded px-4 py-3" required>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Email Address</label>
                            <input type="email" name="email" class="w-full bg-zinc-800 border-zinc-700 text-white focus:border-gold-500 focus:ring-gold-500 rounded px-4 py-3" required>
                        </div>
                        <div class="mb-8">
                            <label class="block text-gray-400 text-xs font-bold uppercase tracking-widest mb-2">Phone Number</label>
                            <input type="text" name="phone" class="w-full bg-zinc-800 border-zinc-700 text-white focus:border-gold-500 focus:ring-gold-500 rounded px-4 py-3">
                        </div>
                        <div class="flex justify-center">
                            <button type="submit" class="px-8 py-3 bg-gold-600 hover:bg-gold-500 text-black font-bold uppercase tracking-widest transition">
                                Confirm Booking
                            </button>
                        </div>
                    </form>
                @endif

            </div>
        </div>
    </main>
</body>
</html>
