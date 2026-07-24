<!-- Footer -->
<footer class="bg-[#0B1120] border-t border-white/10 py-16 text-slate-300">
    <div
        class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 md:grid-cols-3 gap-12">

        <!-- Column 1: Brand -->
        <div class="space-y-6">
            <div class="flex items-center gap-3">
                <img src="{{ asset('favicon.png') }}" alt="PT. Sinergi Tiga Pilar Utama Logo"
                    class="h-10 w-auto filter brightness-0 invert">
                <span class="font-bold text-2xl text-white tracking-tight">Sinergi Tiga Pilar Utama</span>
            </div>
            <p class="font-medium text-slate-400 italic">
                "Solusi finansial yang tumbuh bersama bisnis Anda."
            </p>
            <p class="text-sm text-slate-400 leading-relaxed">
                Solusi lengkap untuk investasi dan permodalan. Dibangun khusus untuk kebutuhan pengusaha Indonesia dalam
                memajukan usahanya.
            </p>
        </div>

        <!-- Column 2: Navigation -->
        <div>
            <h3 class="font-bold text-white text-lg mb-6">Navigasi</h3>
            <ul class="space-y-4 text-sm font-medium text-slate-400">
                <li><a href="{{ route('beranda') }}" class="hover:text-primary transition-colors">Beranda</a></li>
                <li><a href="{{ route('profil') }}" class="hover:text-primary transition-colors">Profil Perusahaan</a>
                </li>
                <li><a href="{{ route('layanan') }}" class="hover:text-primary transition-colors">Layanan & Produk</a>
                </li>
                <li><a href="{{ route('kontak') }}" class="hover:text-primary transition-colors">Hubungi Kami</a></li>
                <li><a href="#" class="hover:text-primary transition-colors">Cara Pengajuan</a></li>
            </ul>
        </div>

        <!-- Column 3: Contact Info -->
        <div>
            <h3 class="font-bold text-white text-lg mb-6">Hubungi Kami</h3>
            <ul class="space-y-5 text-sm text-slate-400">
                <!-- Location 1 -->
                <li class="flex items-start gap-3">
                    <span class="material-symbols-outlined text-primary text-xl">location_on</span>
                    <div>
                        <strong class="block text-white font-semibold mb-1">Head Office:</strong>
                        Jl. Windu No.33, Lkr. Sel., Kec. Lengkong, Kota Bandung, Jawa Barat.
                    </div>
                </li>
                <!-- Email -->
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-xl">mail</span>
                    <a href="mailto:sinergitigapilarutama@gmail.com"
                        class="hover:text-primary transition-colors">sinergitigapilarutama@gmail.com</a>
                </li>
                <!-- Phone -->
                <li class="flex items-center gap-3">
                    <span class="material-symbols-outlined text-primary text-xl">call</span>
                    <a href="tel:+628133713987" class="hover:text-primary transition-colors">(022) 7308671 </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Bottom Footer (Copyright) -->
    <div
        class="mt-16 pt-8 border-t border-white/10 max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop text-center text-sm text-slate-500">
        © 2026 PT. Sinergi Tiga Pilar Utama.
    </div>
</footer>