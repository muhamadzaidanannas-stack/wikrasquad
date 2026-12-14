<aside
    class="relative z-20 w-52 min-h-screen flex flex-col justify-between !text-white select-none shrink-0 bg-cover bg-center shadow-[4px_0_15px_rgba(0,0,0,0.15)]"
    style="background-image: url('{{ asset('images/sidebar.jpg') }}');">

    {{-- Overlay gelap agar tulisan putih kontras & tajam --}}
    <div class="absolute inset-0 bg-black/55"></div>

    {{-- BAGIAN ATAS: JUDUL ROLE & LOGO --}}
    <div class="relative z-10 flex flex-col ">
        <div class="px-4 py-4 border-b border-white/40 text-center">
            <h1 class="!text-white !text-[28px] leading-tight font-extrabold tracking-wide capitalize m-0">
                {{ Auth::check() ? trim(Auth::user()->role) : 'Guest' }}
            </h1>
        </div>

        <div class="flex justify-center mt-16 mb-2">
            <img src="{{ asset('images/logo-bola.jpeg') }}" alt="Logo Wikrama FC"
                class="w-20 h-20 object-cover rounded-full drop-shadow-lg">
        </div>
    </div>

    {{-- BAGIAN MENU BERDASARKAN ROLE --}}
    <div class="relative z-10 flex-1 flex flex-col justify-start pt-18 pb-8">
        <nav class="px-5 space-y-4">
            @php
                $userRole = Auth::check() ? strtolower(trim(Auth::user()->role)) : '';
            @endphp

            {{-- Menu untuk Coach --}}
            @if ($userRole === 'coach')
                <a href="{{ route('coach.dashboard') }}"
                    class="flex items-center gap-3 pb-2 !text-white no-underline text-[15px] font-semibold border-b-2 transition-all duration-200 {{ request()->routeIs('coach.dashboard') ? 'border-white' : 'border-transparent hover:border-white/75' }}">
                    <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M3 3h8v8H3V3zm10 0h8v8h-8V3zM3 13h8v8H3v-8zm10 0h8v8h-8v-8z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('coach.attendances.index') }}"
                    class="flex items-center gap-3 pb-2 !text-white no-underline text-[15px] font-semibold border-b-2 transition-all duration-200 {{ request()->routeIs('coach.attendances.*') ? 'border-white' : 'border-transparent hover:border-white/75' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z" />
                        <circle cx="12" cy="10" r="3" />
                        <path stroke-linecap="round" d="M7 17c1.5-2 3.5-3 5-3s3.5 1 5 3" />
                    </svg>
                    <span>Absensi</span>
                </a>

                <a href="{{ route('cash.index') }}"
                    class="flex items-center gap-3 pb-2 !text-white no-underline text-[15px] font-semibold border-b-2 transition-all duration-200 {{ request()->routeIs('cash.*') ? 'border-white' : 'border-transparent hover:border-white/75' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <rect x="4" y="4" width="16" height="16" rx="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 9l8 4 8-4" />
                        <circle cx="12" cy="13" r="1" fill="currentColor" />
                    </svg>
                    <span>Kas</span>
                </a>

            {{-- Menu untuk Captain --}}
            @elseif ($userRole === 'captain')
                <a href="{{ route('captain.dashboard') }}"
                    class="flex items-center gap-3 pb-2 !text-white no-underline text-[15px] font-semibold border-b-2 transition-all duration-200 {{ request()->routeIs('captain.dashboard') ? 'border-white' : 'border-transparent hover:border-white/75' }}">
                    <svg class="w-5 h-5 shrink-0" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M3 3h8v8H3V3zm10 0h8v8h-8V3zM3 13h8v8H3v-8zm10 0h8v8h-8v-8z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('cash.index') }}"
                    class="flex items-center gap-3 pb-2 !text-white no-underline text-[15px] font-semibold border-b-2 transition-all duration-200 {{ request()->routeIs('cash.*') ? 'border-white' : 'border-transparent hover:border-white/75' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <rect x="4" y="4" width="16" height="16" rx="2" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 9l8 4 8-4" />
                        <circle cx="12" cy="13" r="1" fill="currentColor" />
                    </svg>
                    <span>Kas</span>
                </a>

                <a href="{{ route('captain.cash.recap') }}"
                    class="flex items-center gap-3 pb-2 !text-white no-underline text-[15px] font-semibold border-b-2 transition-all duration-200 {{ request()->routeIs('captain.cash.recap') ? 'border-white' : 'border-transparent hover:border-white/75' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 12a9 9 0 1 0 3-6.7L3 8" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3v5h5" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 7v5l3 2" />
                    </svg>
                    <span>Rekap Kas</span>
                </a>

            {{-- Menu untuk Player --}}
            @else
                <a href="{{ route('player.dashboard') }}"
                    class="flex items-center gap-3 pb-2 !text-white no-underline text-[15px] font-semibold border-b-2 transition-all duration-200 {{ request()->routeIs('player.dashboard') ? 'border-white' : 'border-transparent hover:border-white/75' }}">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 10.5L12 3l9 7.5V20a1 1 0 0 1-1 1h-5v-6H9v6H4a1 1 0 0 1-1-1v-9.5z" />
                    </svg>
                    <span>Home</span>
                </a>
            @endif
        </nav>
    </div>

    {{-- BAGIAN BAWAH: BUTTON LOGOUT --}}
    <div class="relative z-10 px-5 pb-6">
        @if (Auth::check())
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="flex items-center gap-3 pb-2 text-[15px] font-semibold !text-white bg-transparent border-0 border-b-2 border-transparent hover:border-red-300 hover:!text-red-300 transition-all duration-200 cursor-pointer">
                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="2"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M15 3H6a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M10 12h11m0 0l-4-4m4 4l-4 4" />
                    </svg>
                    <span>Log Out</span>
                </button>
            </form>
        @endif
    </div>
</aside>
