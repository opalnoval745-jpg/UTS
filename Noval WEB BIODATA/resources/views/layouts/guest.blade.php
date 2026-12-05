<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#103d33">
    <meta name="description" content="Masuk ke Portal Biodata Mahasiswa Diploma III menggunakan email atau NIM.">
    <title>@yield('title', 'Masuk') · {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="guest-body">
    @yield('content')
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
