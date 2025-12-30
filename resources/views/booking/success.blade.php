<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Booking Confirmed | Elegance Salon</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-luxury-black text-gray-100 font-sans h-screen flex flex-col items-center justify-center">

    <div class="max-w-md w-full px-4 text-center">
        <div class="w-24 h-24 bg-green-500/20 text-green-500 rounded-full flex items-center justify-center mx-auto mb-6">
            <svg class="w-12 h-12" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
        </div>
        
        <h1 class="font-serif text-4xl text-gold-500 mb-4">Confirmed!</h1>
        <p class="text-gray-300 text-lg mb-8 leading-relaxed">
            Your appointment has been successfully booked. We have sent a confirmation email with the details.
        </p>
        
        <a href="/" class="px-8 py-3 bg-zinc-800 border border-zinc-700 hover:border-gold-500 hover:text-gold-500 text-white font-bold uppercase tracking-widest transition inline-block">
            Back to Home
        </a>
    </div>

</body>
</html>
