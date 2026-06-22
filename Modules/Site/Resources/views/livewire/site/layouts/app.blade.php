<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport"
        content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=0" />
    <title>
        @yield('title')
    </title>

    <meta name="csrf-token" content="{{ csrf_token() }}">
    {!! seo() !!}

    <livewire:site::site.layouts.styles />
    @livewireStyles
    @stack('styles')


</head>

<body class="default_home">



    <!-- Content Slot -->

    <livewire:site::site.layouts.header />
    <livewire:site::site.layouts.navbar />
    <livewire:site::site.layouts.mini-cart />
    <livewire:site::site.layouts.mobil-menu-area />
    {{ $slot ?? '' }}


    <livewire:site::site.layouts.footer />
    <livewire:site::site.layouts.scripts />

    @livewireScripts


    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const loader = document.getElementById("loader");
            const slot = document.getElementById("slot-wrapper");


            window.addEventListener("load", () => {
                if (loader) {

                    setTimeout(() => {
                        loader.style.opacity = "0";
                    }, 800);


                    setTimeout(() => {
                        loader.style.display = "none";
                        if (slot) {
                            slot.classList.add("show");
                        }
                    }, 400);
                }
            });
        });
    </script>


    @stack('scripts')
    @stack('js')






</body>

</html>