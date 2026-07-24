<!DOCTYPE html>
<html class="scroll-smooth" lang="id">

<head>
    <meta charset="utf-8">
    <meta content="width=device-width, initial-scale=1.0" name="viewport">

    <!-- SEO Tags -->
    <title>{{ $title ?? 'PT Sinergi Tiga Pilar Utama - Solusi Finansial Terpercaya' }}</title>
    <meta name="description" content="{{ $meta_description ?? 'Sinergi Tiga Pilar Utama adalah perusahaan investasi dan pembiayaan UKM yang berfokus pada transparansi, keamanan, dan keahlian tingkat tinggi untuk mengakselerasi pertumbuhan bisnis Anda.' }}">
    <meta name="keywords" content="{{ $meta_keywords ?? 'Investasi UKM, Solusi Finansial, PT Sinergi Tiga Pilar Utama, STPU, Pembiayaan Tanpa Agunan, Kemitraan Investasi, Modal Kerja' }}">
    <link rel="canonical" href="{{ url()->current() }}">

    <!-- Open Graph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta property="og:title" content="{{ $title ?? 'PT Sinergi Tiga Pilar Utama - Solusi Finansial Terpercaya' }}">
    <meta property="og:description" content="{{ $meta_description ?? 'Sinergi Tiga Pilar Utama adalah perusahaan investasi dan pembiayaan UKM yang berfokus pada transparansi, keamanan, dan keahlian tingkat tinggi.' }}">
    <meta property="og:image" content="{{ asset('favicon.png') }}">
    <meta property="og:site_name" content="PT Sinergi Tiga Pilar Utama">

    <!-- Twitter -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:url" content="{{ url()->current() }}">
    <meta name="twitter:title" content="{{ $title ?? 'PT Sinergi Tiga Pilar Utama - Solusi Finansial Terpercaya' }}">
    <meta name="twitter:description" content="{{ $meta_description ?? 'Sinergi Tiga Pilar Utama adalah perusahaan investasi dan pembiayaan UKM yang berfokus pada transparansi, keamanan, dan keahlian tingkat tinggi.' }}">
    <meta name="twitter:image" content="{{ asset('favicon.png') }}">

    <!-- Schema.org JSON-LD -->
    <script type="application/ld+json">
    {
      "@@context": "https://schema.org",
      "@@type": "Organization",
      "name": "PT Sinergi Tiga Pilar Utama",
      "url": "{{ url('/') }}",
      "logo": "{{ asset('favicon.png') }}",
      "description": "Perusahaan penyedia solusi pembiayaan modal kerja dan kemitraan investasi tanpa agunan di Indonesia.",
      "address": {
        "@@type": "PostalAddress",
        "streetAddress": "Jl. Windu No.33, Lkr. Sel., Kec. Lengkong",
        "addressLocality": "Kota Bandung",
        "addressRegion": "Jawa Barat",
        "postalCode": "40263",
        "addressCountry": "ID"
      },
      "contactPoint": {
        "@@type": "ContactPoint",
        "telephone": "(022) 7308671",
        "contactType": "customer service",
        "email": "sinergitigapilarutama@gmail.com",
        "areaServed": "ID",
        "availableLanguage": "Indonesian"
      }
    }
    </script>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=block" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-background text-on-surface font-body-md overflow-x-hidden">
    {{ $slot }}
</body>

</html>
