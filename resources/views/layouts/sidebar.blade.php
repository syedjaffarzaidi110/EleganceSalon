<div class="hidden md:flex flex-col w-64 bg-luxury-black border-r border-zinc-800">
    <div class="flex items-center justify-center h-20 shadow-md">
        <h1 class="text-3xl font-serif font-bold text-gold-500 tracking-wider">ELEGANCE</h1>
    </div>
    <ul class="flex-col py-4 space-y-1">
        <!-- Dashboard Link -->
        <li>
            <a href="{{ route('dashboard') }}" class="relative flex flex-row items-center h-11 focus:outline-none hover:bg-zinc-800 text-gray-300 hover:text-gold-400 border-l-4 border-transparent hover:border-gold-500 pr-6 {{ request()->routeIs('dashboard') ? 'bg-zinc-800 text-gold-500 border-gold-500' : '' }}">
                <span class="inline-flex justify-center items-center ml-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                </span>
                <span class="ml-2 text-sm tracking-wide truncate">Dashboard</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.appointments.index') }}" class="relative flex flex-row items-center h-11 focus:outline-none hover:bg-zinc-800 text-gray-300 hover:text-gold-400 border-l-4 border-transparent hover:border-gold-500 pr-6 {{ request()->routeIs('admin.appointments.*') ? 'bg-zinc-800 text-gold-500 border-gold-500' : '' }}">
                <span class="inline-flex justify-center items-center ml-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                </span>
                <span class="ml-2 text-sm tracking-wide truncate">Appointments</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.calendar') }}" class="relative flex flex-row items-center h-11 focus:outline-none hover:bg-zinc-800 text-gray-300 hover:text-gold-400 border-l-4 border-transparent hover:border-gold-500 pr-6 {{ request()->routeIs('admin.calendar') ? 'bg-zinc-800 text-gold-500 border-gold-500' : '' }}">
                <span class="inline-flex justify-center items-center ml-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </span>
                <span class="ml-2 text-sm tracking-wide truncate">Calendar</span>
            </a>
        </li>

        @if(auth()->user()->hasRole('admin'))
        <!-- Admin Links -->
        <li class="px-5 py-2">
            <div class="flex flex-row items-center h-8">
                <div class="text-xs font-light tracking-wide text-gray-500 uppercase">Management</div>
            </div>
        </li>
        <li>
            <a href="{{ route('admin.services.index') }}" class="relative flex flex-row items-center h-11 focus:outline-none hover:bg-zinc-800 text-gray-300 hover:text-gold-400 border-l-4 border-transparent hover:border-gold-500 pr-6 {{ request()->routeIs('admin.services.*') ? 'bg-zinc-800 text-gold-500 border-gold-500' : '' }}">
                <span class="inline-flex justify-center items-center ml-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M刀4 6h16M4 10h16M4 14h16M4 18h16"></path></svg> <!-- Need better icon -->
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                </span>
                <span class="ml-2 text-sm tracking-wide truncate">Services</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.staff.index') }}" class="relative flex flex-row items-center h-11 focus:outline-none hover:bg-zinc-800 text-gray-300 hover:text-gold-400 border-l-4 border-transparent hover:border-gold-500 pr-6 {{ request()->routeIs('admin.staff.*') ? 'bg-zinc-800 text-gold-500 border-gold-500' : '' }}">
                <span class="inline-flex justify-center items-center ml-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path></svg>
                </span>
                <span class="ml-2 text-sm tracking-wide truncate">Staff</span>
            </a>
        </li>
        <!-- Placeholders for future modules -->
        <li>
            <a href="{{ route('admin.clients.index') }}" class="relative flex flex-row items-center h-11 focus:outline-none hover:bg-zinc-800 text-gray-300 hover:text-gold-400 border-l-4 border-transparent hover:border-gold-500 pr-6 {{ request()->routeIs('admin.clients.*') ? 'bg-zinc-800 text-gold-500 border-gold-500' : '' }}">
                <span class="inline-flex justify-center items-center ml-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                </span>
                <span class="ml-2 text-sm tracking-wide truncate">Clients</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.inventory.index') }}" class="relative flex flex-row items-center h-11 focus:outline-none hover:bg-zinc-800 text-gray-300 hover:text-gold-400 border-l-4 border-transparent hover:border-gold-500 pr-6 {{ request()->routeIs('admin.inventory.*') ? 'bg-zinc-800 text-gold-500 border-gold-500' : '' }}">
                <span class="inline-flex justify-center items-center ml-4">
                   <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                </span>
                <span class="ml-2 text-sm tracking-wide truncate">Inventory</span>
            </a>
        </li>
        <li>
            <a href="{{ route('admin.reports.index') }}" class="relative flex flex-row items-center h-11 focus:outline-none hover:bg-zinc-800 text-gray-300 hover:text-gold-400 border-l-4 border-transparent hover:border-gold-500 pr-6 {{ request()->routeIs('admin.reports.*') ? 'bg-zinc-800 text-gold-500 border-gold-500' : '' }}">
                <span class="inline-flex justify-center items-center ml-4">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                </span>
                <span class="ml-2 text-sm tracking-wide truncate">Reports</span>
            </a>
        </li>
        @endif

        @if(auth()->user()->hasRole('receptionist'))
         <!-- Receptionist Links -->
        @endif
        
    </ul>
</div>
