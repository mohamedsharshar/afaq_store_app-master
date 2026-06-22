<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <title>@yield('title')</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    {!! seo() !!}
    @include('site::layouts.style')

</head>

<body class="default_home">
    @include('site::layouts.header')
    @include('site::layouts.nav')
    <!-- @include('site::layouts.mini_cart') -->
    <livewire:site::site.components.mini-cart/>
    @include('site::layouts.mobil-menu-area')
    @livewireStyles

    @yield('content')

    @livewireScripts
    <x-notify::notify />
        @notifyJs
    @include('site::layouts.footer')
    @include('site::layouts.script')

</body>



</html>
