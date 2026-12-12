@php
    $ogTitle = trim(config('app.name').' — '.trim((string) config('app.company_name')));
    $ogDesc = 'منظومة المراسلات الإلكترونية: الوثائق، المحادثات، التذكيرات والإشعارات.';
    $ogUrl = url('/');
    $ogImage = \App\Support\PwaUrl::staticUrl('img/logoo.png');
@endphp
<meta name="description" content="{{ $ogDesc }}">
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $ogTitle }}">
<meta property="og:title" content="{{ $ogTitle }}">
<meta property="og:description" content="{{ $ogDesc }}">
<meta property="og:url" content="{{ $ogUrl }}">
<meta property="og:locale" content="ar_AR">
<meta property="og:image" content="{{ $ogImage }}">
<meta property="og:image:secure_url" content="{{ $ogImage }}">
<meta property="og:image:type" content="image/png">
<meta property="og:image:width" content="512">
<meta property="og:image:height" content="512">
<meta property="og:image:alt" content="{{ $ogTitle }}">
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $ogTitle }}">
<meta name="twitter:description" content="{{ $ogDesc }}">
<meta name="twitter:image" content="{{ $ogImage }}">
<link rel="image_src" href="{{ $ogImage }}">
