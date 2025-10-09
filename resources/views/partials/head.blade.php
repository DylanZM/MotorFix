<meta charset="utf-8" />
<meta name="viewport" content="width=device-width, initial-scale=1.0" />

<title>{{ $title ?? config('app.name') }}</title>

<!-- Tu favicon personalizado de MotorFix -->
<link rel="icon" href="{{ asset('img/MotorFixlogoicon.ico') }}" type="image/x-icon">
<link rel="shortcut icon" href="{{ asset('img/MotorFixlogoicon.ico') }}" type="image/x-icon">
<link rel="apple-touch-icon" href="{{ asset('img/MotorFixlogoicon.ico') }}">

<link rel="preconnect" href="https://fonts.bunny.net">
<link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />

{{-- Cargar directamente el CSS generado --}}
<link rel="stylesheet" href="{{ asset('build/assets/app-eLCQC0Z8.css') }}">
<script type="module" src="{{ asset('build/assets/app-l0sNRNKZ.js') }}"></script>

@fluxAppearance