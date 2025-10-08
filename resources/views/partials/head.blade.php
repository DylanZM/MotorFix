<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>{{ $title ?? config('app.name') }}</title>

<!-- Tu favicon personalizado de MotorFix -->
<link rel="icon" href="{{ asset('img/MotorFixlogoicon.ico') }}" type="image/x-icon">
<link rel="shortcut icon" href="{{ asset('img/MotorFixlogoicon.ico') }}" type="image/x-icon">
<link rel="apple-touch-icon" href="{{ asset('img/MotorFixlogoicon.ico') }}">

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

{{-- Usar CDN en producción, Vite en desarrollo --}}
@if(app()->environment('production'))
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: {
                extend: {
                    colors: {
                        'primary': {
                            50: '#f0f9ff',
                            100: '#e0f2fe',
                            200: '#bae6fd',
                            300: '#7dd3fc',
                            400: '#38bdf8',
                            500: '#0ea5e9',
                            600: '#0284c7',
                            700: '#0369a1',
                            800: '#075985',
                            900: '#0c4a6e',
                            950: '#082f49',
                        }
                    }
                }
            }
        }
    </script>
    {{-- Comentamos fluxAppearance en producción --}}
@else
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance
@endif