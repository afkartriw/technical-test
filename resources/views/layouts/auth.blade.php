<!DOCTYPE html>

<html
    lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    class="light-style layout-wide layout-menu-fixed"
    dir="ltr"
    data-theme="light"
    data-assets-path="/assets/vendor/"
    data-template="vertical-menu-template-auth"
>
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'MPP ERP') }} &mdash; @yield('title', 'Login')</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('assets/img/favicon/favicon.ico') }}" />
    
    {{-- Sneat Core CSS (Bootstrap 5.3 + theme) --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/core.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/theme-default.css') }}" />
    <link rel="stylesheet" href="{{ asset('assets/vendor/css/pages/page-auth.css') }}" />

    {{-- BoxIcons --}}
    <link rel="stylesheet" href="{{ asset('assets/vendor/fonts/boxicons.css') }}" />

    @stack('styles')
</head>

<body>
    {{-- Page Content --}}
    @yield('content')

    @include('layouts.partials.alert')
    @stack('scripts')
</body>
</html>
