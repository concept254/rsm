<!DOCTYPE html>
<html lang="en-ZA">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#222223">
    @php($meta = $page['props']['meta'] ?? [])
    <meta name="description" content="{{ $meta['description'] ?? 'Rosebank Sunday Market: craft, vintage, food and entertainment every Sunday in Rosebank, Johannesburg.' }}">
    <meta property="og:title" content="{{ $meta['title'] ?? 'Rosebank Sunday Market' }}">
    <meta property="og:image" content="{{ asset('icon-512.png') }}">
    <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="48x48">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <style>
        #boot { position: fixed; inset: 0; z-index: 100; display: grid; place-content: center; justify-items: center; gap: 14px; background: #f3f1ed; color: #222223; font: 600 15px system-ui, sans-serif; }
        #boot i { width: 46px; height: 46px; border-radius: 50%; border: 5px solid #e5e2dc; border-top-color: #a14f33; animation: boot .8s linear infinite; }
        @keyframes boot { to { transform: rotate(360deg); } }
    </style>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body>
    <div id="boot" role="status"><i></i><span>Loading the market</span></div>
    <noscript><style>#boot { display: none; }</style><p style="padding:20px">Please switch on JavaScript to use this website.</p></noscript>
    @inertia
</body>
</html>
