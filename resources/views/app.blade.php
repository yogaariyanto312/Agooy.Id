<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Yoga Ariyanto — QC Engineer &amp; Creative Web Developer</title>
    <meta name="description" content="Yoga Ariyanto — Quality Control Engineer and Creative Web Developer crafting precise systems and premium web experiences with Laravel, React, and modern tooling.">
    <meta name="author" content="Yoga Ariyanto">
    <meta name="keywords" content="Yoga Ariyanto, QC Engineer, Web Developer, Laravel, React, Full Stack, Portfolio, Indonesia">
    <link rel="canonical" href="https://yogaariyanto.com/">
    <link rel="icon" type="image/svg+xml" href="/favicon.svg">

    <meta property="og:type" content="website">
    <meta property="og:site_name" content="Yoga Ariyanto">
    <meta property="og:title" content="Yoga Ariyanto — QC Engineer &amp; Creative Web Developer">
    <meta property="og:description" content="Precision engineering meets premium web craft. Explore the work of Yoga Ariyanto.">
    <meta property="og:url" content="https://yogaariyanto.com/">

    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="Yoga Ariyanto — QC Engineer &amp; Creative Web Developer">
    <meta name="twitter:description" content="Precision engineering meets premium web craft.">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@400;500;600;700&family=Inter:wght@400;500;600&family=IBM+Plex+Mono:wght@400;500&display=swap" rel="stylesheet">

    <script type="application/ld+json" nonce="{{ $cspNonce ?? '' }}">
        {!! json_encode([
            '@context' => 'https://schema.org',
            '@type' => 'Person',
            'name' => 'Yoga Ariyanto',
            'url' => 'https://yogaariyanto.com/',
            'email' => 'mailto:yogaariyanto312@gmail.com',
            'jobTitle' => 'QC Engineer & Web Developer',
            'worksFor' => ['@type' => 'Organization', 'name' => 'PT. Asata Utama Electrical Industries'],
            'sameAs' => [
                'https://github.com/yogaariyanto312',
                'https://www.instagram.com/agoy_312',
                'https://card.yogaariyanto.com',
            ],
            'knowsAbout' => ['Quality Control', 'Web Development', 'Laravel', 'React', 'Electrical Inspection', 'IoT'],
        ]) !!}
    </script>
    <script async src="https://code.iconify.design/iconify-icon/2.1.0/iconify-icon.min.js"></script>

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/main.tsx'])
</head>
<body>
    <div id="root"></div>
</body>
</html>
