<!-- Hero Section -->
<section class="relative pt-32 pb-20 md:pt-48 md:pb-32 overflow-hidden" id="capital">
    <!-- Subtle Background Decoration -->
    <div class="absolute top-0 right-0 w-1/3 h-full bg-gradient-to-l from-primary/5 to-transparent pointer-events-none">
    </div>
    <div
        class="absolute top-1/2 left-0 w-64 h-64 bg-tertiary/10 rounded-full blur-[80px] -translate-y-1/2 pointer-events-none">
    </div>

    <!-- Floating Shapes Accessories -->
    <div
        class="absolute top-20 left-[5%] w-16 h-16 bg-[#a2c8f8] rounded-xl rotate-12 opacity-60 backdrop-blur-md hidden md:block animate-[pulse_4s_ease-in-out_infinite]">
    </div>
    <div
        class="absolute top-40 left-[1%] w-12 h-12 bg-[#64b5f6] rounded-lg -rotate-12 opacity-50 backdrop-blur-md hidden md:block">
    </div>
    <div
        class="absolute top-10 right-[25%] w-20 h-20 bg-[#e0e7ff] rounded-2xl rotate-45 opacity-60 backdrop-blur-md hidden md:block animate-[pulse_5s_ease-in-out_infinite]">
    </div>
    <div class="absolute -bottom-10 right-[15%] w-24 h-24 bg-[#a2c8f8] rounded-full opacity-30 blur-xl hidden md:block">
    </div>
    <div
        class="max-w-container-max mx-auto px-margin-mobile md:px-margin-desktop grid grid-cols-1 lg:grid-cols-2 items-center gap-12">

        <!-- Text Content -->
        <div class="z-10 text-center lg:text-left">
            <div
                class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-tertiary/10 text-tertiary mb-6 font-label-sm text-label-sm">
                <span class="w-2 h-2 rounded-full bg-tertiary animate-pulse"></span>
                Siap bekerja sama dengan anda
            </div>

            <h1 class="font-headline-xl text-[40px] md:text-headline-xl text-on-surface mb-6 leading-tight">
                Kerjasama Investasi Tanpa Jaminan dan Tanpa Bunga: <span class="text-primary">Cepat, Fleksibel,
                    Terpercaya.</span>
            </h1>

            <p class="font-body-lg text-body-lg text-on-surface-variant mb-10 max-w-xl mx-auto lg:mx-0">
                Percepat pertumbuhan usaha Anda dengan kerjasama investasi tanpa agunan yang dirancang untuk pengusaha
                modern.
            </p>

            <div class="flex flex-col sm:flex-row gap-4 justify-center lg:justify-start">
                <a href="{{ route('layanan') }}"
                    class="inline-block border-2 border-primary text-primary px-8 py-4 rounded-xl font-label-md text-body-md hover:bg-primary hover:text-white transition-all active:scale-95 text-center">
                    Pelajari Selengkapnya
                </a>
            </div>
        </div>

        <!-- Image Content -->
        <div class="relative group">
            <div
                class="absolute -inset-4 bg-primary/10 rounded-[2rem] blur-3xl group-hover:bg-primary/20 transition-all duration-700">
            </div>

            <div
                class="relative w-full rounded-[2rem] overflow-hidden soft-float border border-outline-variant/30 bg-transparent">
                <img class="w-full h-auto" alt="Tampilan Antarmuka Website STPU di Monitor Komputer"
                    src="{{ asset('images/hero-image.png') }}">
            </div>

            <!-- Floating Metrics -->
            <div
                class="absolute -bottom-6 -left-6 bg-white p-6 rounded-2xl soft-float hidden md:block border border-outline-variant/20">
                <div class="flex items-center gap-4">
                    <div class="w-12 h-12 bg-tertiary/10 rounded-full flex items-center justify-center text-tertiary">
                        <span class="material-symbols-outlined"
                            style="font-variation-settings: &quot;FILL&quot; 1;">bolt</span>
                    </div>
                    <div>
                        <div class="font-label-sm text-on-surface-variant">Future Invesment</div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</section>