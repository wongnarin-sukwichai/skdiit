<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    {{-- Sub-path the app is served under (e.g. /skdiit), read by resources/js/utils/url.js --}}
    <meta name="base-path" content="{{ request()->getBaseUrl() }}">
    <title inertia>SKDIIT 2027</title>
    {{-- ?v= makes browsers drop an icon cached from another project on localhost --}}
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}?v=2">

    {{-- Site fonts: Inter for Latin text and digits (public/fonts/Inter, one variable file), Mornamchi for Thai; preload what every page uses --}}
    <link rel="preload" href="{{ asset('fonts/Inter/inter-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/Mornamchi/WOFF2%20Files/Mornamchi-Regular.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="{{ asset('fonts/Mornamchi/WOFF2%20Files/Mornamchi-Bold.woff2') }}" as="font" type="font/woff2" crossorigin>
    {{-- Here, not in app.css: under `npm run dev` the stylesheet is served by Vite and /fonts/... would point there; asset() adds the sub-path on the server.
         Light 300, Regular 400, Bold 700; medium (500) and semibold (600) use the Regular and Bold files. --}}
    <style>
        @font-face {
            font-family: 'Inter';
            font-weight: 100 900;
            font-style: normal;
            font-display: swap;
            src: url('{{ asset('fonts/Inter/inter-latin-wght-normal.woff2') }}') format('woff2');
            unicode-range: U+0000-00FF,U+0131,U+0152-0153,U+02BB-02BC,U+02C6,U+02DA,U+02DC,U+0304,U+0308,U+0329,U+2000-206F,U+20AC,U+2122,U+2191,U+2193,U+2212,U+2215,U+FEFF,U+FFFD;
        }
        @font-face {
            font-family: 'Inter';
            font-weight: 100 900;
            font-style: normal;
            font-display: swap;
            src: url('{{ asset('fonts/Inter/inter-latin-ext-wght-normal.woff2') }}') format('woff2');
            unicode-range: U+0100-02BA,U+02BD-02C5,U+02C7-02CC,U+02CE-02D7,U+02DD-02FF,U+0304,U+0308,U+0329,U+1D00-1DBF,U+1E00-1E9F,U+1EF2-1EFF,U+2020,U+20A0-20AB,U+20AD-20C4,U+2113,U+2C60-2C7F,U+A720-A7FF;
        }
        @font-face {
            font-family: 'Mornamchi';
            font-weight: 300;
            font-style: normal;
            font-display: swap;
            src: url('{{ asset('fonts/Mornamchi/WOFF2%20Files/Mornamchi-Light.woff2') }}') format('woff2'),
                 url('{{ asset('fonts/Mornamchi/WOFF%20Files/Mornamchi-Light.woff') }}') format('woff');
        }
        @font-face {
            font-family: 'Mornamchi';
            font-weight: 400;
            font-style: normal;
            font-display: swap;
            src: url('{{ asset('fonts/Mornamchi/WOFF2%20Files/Mornamchi-Regular.woff2') }}') format('woff2'),
                 url('{{ asset('fonts/Mornamchi/WOFF%20Files/Mornamchi-Regular.woff') }}') format('woff');
        }
        @font-face {
            font-family: 'Mornamchi';
            font-weight: 500;
            font-style: normal;
            font-display: swap;
            src: url('{{ asset('fonts/Mornamchi/WOFF2%20Files/Mornamchi-Regular.woff2') }}') format('woff2'),
                 url('{{ asset('fonts/Mornamchi/WOFF%20Files/Mornamchi-Regular.woff') }}') format('woff');
        }
        @font-face {
            font-family: 'Mornamchi';
            font-weight: 600;
            font-style: normal;
            font-display: swap;
            src: url('{{ asset('fonts/Mornamchi/WOFF2%20Files/Mornamchi-Bold.woff2') }}') format('woff2'),
                 url('{{ asset('fonts/Mornamchi/WOFF%20Files/Mornamchi-Bold.woff') }}') format('woff');
        }
        @font-face {
            font-family: 'Mornamchi';
            font-weight: 700;
            font-style: normal;
            font-display: swap;
            src: url('{{ asset('fonts/Mornamchi/WOFF2%20Files/Mornamchi-Bold.woff2') }}') format('woff2'),
                 url('{{ asset('fonts/Mornamchi/WOFF%20Files/Mornamchi-Bold.woff') }}') format('woff');
        }
    </style>

    {{-- Apply the saved admin theme before paint (default: light) --}}
    <script>
        try { if (localStorage.getItem('skdiit-theme') === 'dark') document.documentElement.classList.add('dark'); } catch (e) {}
    </script>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @inertiaHead
</head>
<body class="font-sans antialiased">
    @inertia
</body>
</html>
