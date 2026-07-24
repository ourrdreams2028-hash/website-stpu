<!-- TopNavBar -->
<nav class="fixed top-0 w-full z-50 bg-surface/80 backdrop-blur-md shadow-sm">
    <div
        class="flex justify-between items-center px-margin-mobile md:px-margin-desktop py-4 max-w-container-max mx-auto">
        <div class="flex-shrink max-w-[75%] sm:max-w-none"><a href="{{ route('beranda') }}"
                class="flex items-center gap-2 sm:gap-4">
                <img src="{{ asset('favicon.png') }}" alt="PT. Sinergi Tiga Pilar Utama Logo"
                    class="h-8 sm:h-10 w-auto flex-shrink-0">
                <span class="font-bold text-primary text-sm sm:text-base md:text-lg lg:text-xl leading-tight">PT.
                    Sinergi Tiga Pilar Utama</span>
            </a></div>
        <div class="hidden md:flex gap-8 items-center">
            <a class="relative transition-colors font-label-md text-label-md {{ request()->routeIs('beranda') ? 'text-primary after:absolute after:-bottom-1.5 after:left-0 after:w-full after:h-[2px] after:bg-primary after:rounded-full' : 'text-on-surface-variant hover:text-primary' }}"
                href="{{ route('beranda') }}">Beranda</a>
            <a class="relative transition-colors font-label-md text-label-md {{ request()->routeIs('profil') ? 'text-primary after:absolute after:-bottom-1.5 after:left-0 after:w-full after:h-[2px] after:bg-primary after:rounded-full' : 'text-on-surface-variant hover:text-primary' }}"
                href="{{ route('profil') }}">Profil</a>
            <a class="relative transition-colors font-label-md text-label-md {{ request()->routeIs('layanan') ? 'text-primary after:absolute after:-bottom-1.5 after:left-0 after:w-full after:h-[2px] after:bg-primary after:rounded-full' : 'text-on-surface-variant hover:text-primary' }}"
                href="{{ route('layanan') }}">Layanan</a>
            <a class="relative transition-colors font-label-md text-label-md {{ request()->routeIs('cara-pengajuan') ? 'text-primary after:absolute after:-bottom-1.5 after:left-0 after:w-full after:h-[2px] after:bg-primary after:rounded-full' : 'text-on-surface-variant hover:text-primary' }}"
                href="{{ route('cara-pengajuan') }}">Cara Pengajuan</a>
            <a class="relative transition-colors font-label-md text-label-md {{ request()->routeIs('kontak') ? 'text-primary after:absolute after:-bottom-1.5 after:left-0 after:w-full after:h-[2px] after:bg-primary after:rounded-full' : 'text-on-surface-variant hover:text-primary' }}"
                href="{{ route('kontak') }}">Kontak</a>
            <a class="flex items-center gap-2 bg-[#25D366] hover:bg-[#128C7E] text-white font-label-md text-label-md px-5 py-2.5 rounded-full transition-colors shadow-sm ml-2"
                href="https://wa.me/6281214488493" target="_blank">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                    <path
                        d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c-.003 1.396.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c.003-3.625 2.952-6.57 6.577-6.57a6.59 6.59 0 0 1 4.646 1.922 6.59 6.59 0 0 1 1.916 4.651c-.004 3.623-2.95 6.568-6.574 6.568z" />
                    <path
                        d="M11.834 9.07c-.198-.1-1.173-.58-1.353-.646-.182-.065-.315-.1-.445.1-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z" />
                </svg>
                Hubungi Kami
            </a>
        </div>
        <!-- Mobile Menu Toggle -->
        <button class="md:hidden text-primary"
            onclick="document.getElementById('mobile-menu').classList.toggle('hidden')">
            <span class="material-symbols-outlined">menu</span>
        </button>
    </div>
    <!-- Mobile Dropdown -->
    <div class="hidden md:hidden bg-surface border-t border-outline-variant px-margin-mobile py-4 space-y-4 shadow-lg"
        id="mobile-menu">
        <a class="block font-label-md {{ request()->routeIs('beranda') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary' }}"
            href="{{ route('beranda') }}">Beranda</a>
        <a class="block font-label-md {{ request()->routeIs('profil') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary' }}"
            href="{{ route('profil') }}">Profil</a>
        <a class="block font-label-md {{ request()->routeIs('layanan') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary' }}"
            href="{{ route('layanan') }}">Layanan</a>
        <a class="block font-label-md {{ request()->routeIs('cara-pengajuan') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary' }}"
            href="{{ route('cara-pengajuan') }}">Cara Pengajuan</a>
        <a class="block font-label-md {{ request()->routeIs('kontak') ? 'text-primary font-bold' : 'text-on-surface-variant hover:text-primary' }}"
            href="{{ route('kontak') }}">Kontak</a>
        <a class="flex items-center justify-center gap-2 bg-[#25D366] hover:bg-[#128C7E] text-white font-label-md text-center py-3 rounded-xl transition-colors mt-4"
            href="https://wa.me/628133713987" target="_blank">
            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" fill="currentColor" viewBox="0 0 16 16">
                <path
                    d="M13.601 2.326A7.85 7.85 0 0 0 7.994 0C3.627 0 .068 3.558.064 7.926c-.003 1.396.366 2.76 1.057 3.965L0 16l4.204-1.102a7.9 7.9 0 0 0 3.79.965h.004c4.368 0 7.926-3.558 7.93-7.93A7.9 7.9 0 0 0 13.6 2.326zM7.994 14.521a6.6 6.6 0 0 1-3.356-.92l-.24-.144-2.494.654.666-2.433-.156-.251a6.56 6.56 0 0 1-1.007-3.505c.003-3.625 2.952-6.57 6.577-6.57a6.59 6.59 0 0 1 4.646 1.922 6.59 6.59 0 0 1 1.916 4.651c-.004 3.623-2.95 6.568-6.574 6.568z" />
                <path
                    d="M11.834 9.07c-.198-.1-1.173-.58-1.353-.646-.182-.065-.315-.1-.445.1-.133.197-.513.646-.627.775-.114.133-.232.148-.43.05-.197-.1-.836-.308-1.592-.985-.59-.525-.985-1.175-1.103-1.372-.114-.198-.011-.304.088-.403.087-.088.197-.232.296-.346.1-.114.133-.198.198-.33.065-.134.034-.248-.015-.347-.05-.099-.445-1.076-.612-1.47-.16-.389-.323-.335-.445-.34-.114-.007-.247-.007-.38-.007a.73.73 0 0 0-.529.247c-.182.198-.691.677-.691 1.654s.71 1.916.81 2.049c.098.133 1.394 2.132 3.383 2.992.47.205.84.326 1.129.418.475.152.904.129 1.246.08.38-.058 1.171-.48 1.338-.943.164-.464.164-.86.114-.943-.049-.084-.182-.133-.38-.232z" />
            </svg>
            Hubungi Kami
        </a>
    </div>
</nav>