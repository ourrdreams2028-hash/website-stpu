<!-- Product Section -->
<section class="relative py-24 bg-white overflow-hidden" id="produk">
    <!-- Hiasan Estetik -->
    <div class="absolute top-0 left-0 w-full h-full bg-[radial-gradient(ellipse_at_top_right,_var(--tw-gradient-stops))] from-primary/5 via-transparent to-transparent pointer-events-none"></div>
    <div class="absolute bottom-[-10%] right-[-5%] w-[400px] h-[400px] bg-tertiary/10 rounded-full blur-[100px] pointer-events-none"></div>
    
    <!-- Floating Ornaments -->
    <div class="absolute top-24 right-[45%] w-4 h-4 bg-primary/40 rounded-full animate-bounce hidden md:block"></div>
    <div class="absolute bottom-32 left-[10%] w-24 h-24 border-[6px] border-secondary/10 rounded-full animate-[spin_12s_linear_infinite] hidden md:block"></div>

    <div class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 lg:grid-cols-2 gap-16 items-center">
        <!-- Kiri: Gambar -->
        <div class="relative group order-2 lg:order-1">
            <div class="absolute -inset-4 bg-gradient-to-r from-primary/20 to-tertiary/20 rounded-[2.5rem] blur-2xl group-hover:blur-3xl transition-all duration-700 opacity-70"></div>
            <div class="relative w-full rounded-[2rem] overflow-hidden border border-white/50 shadow-2xl bg-surface">
                <img class="w-full h-auto object-cover transform group-hover:scale-105 transition-transform duration-700" alt="Produk PT Sinergi Tiga Pilar Utama" src="{{ asset('images/produk-kami.png') }}">
            </div>
            
            <!-- Mini floating card -->
            <div class="absolute -bottom-8 -right-8 bg-white/90 backdrop-blur-md p-5 rounded-2xl shadow-xl border border-white/20 hidden md:flex items-center gap-4 animate-[bounce_4s_ease-in-out_infinite]">
                <div class="w-12 h-12 bg-gradient-to-br from-primary to-[#1565c0] rounded-xl flex items-center justify-center text-white shadow-inner">
                    <span class="material-symbols-outlined">handshake</span>
                </div>
                <div>
                    <div class="font-bold text-on-surface text-sm">Kerjasama</div>
                    <div class="text-xs text-on-surface-variant">Saling Menguntungkan</div>
                </div>
            </div>
        </div>

        <!-- Kanan: Konten Teks -->
        <div class="order-1 lg:order-2 relative z-10">
            <div class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary/10 text-primary mb-6 font-label-sm border border-primary/20">
                <span class="material-symbols-outlined text-[18px]">inventory_2</span>
                Produk Kami
            </div>
            
            <h2 class="font-headline-lg text-4xl md:text-5xl font-bold text-on-surface mb-6 leading-tight">
                Kemitraan Strategis untuk <span class="text-transparent bg-clip-text bg-gradient-to-r from-primary to-tertiary">Pertumbuhan Bisnis</span> yang Berkelanjutan
            </h2>
            
            <div class="bg-surface/50 p-6 rounded-2xl border-l-4 border-primary shadow-sm mb-8 relative overflow-hidden">
                <div class="absolute -right-4 -top-4 text-primary/5 text-9xl font-serif">"</div>
                <p class="font-body-lg text-body-lg text-on-surface-variant leading-relaxed relative z-10">
                    PT Sinergi Tiga Pilar Utama menghadirkan skema Kerjasama Investasi sebagai solusi pembiayaan fleksibel dan inklusif bagi para pelaku usaha yang membutuhkan suntikan permodalan tanpa terbebani skema pinjaman konvensional.
                </p>
            </div>
            
            <a href="{{ route('layanan') }}" class="group inline-flex items-center gap-3 bg-primary text-white px-8 py-4 rounded-xl font-label-md hover:bg-[#1565c0] transition-all shadow-md hover:shadow-xl active:scale-95">
                <span>Pelajari Solusi Kami</span>
                <span class="material-symbols-outlined group-hover:translate-x-1 transition-transform">arrow_forward</span>
            </a>
        </div>
    </div>
</section>
