<!DOCTYPE html>
<html lang="en">

<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta charset="utf-8">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@hasSection('meta_og_title')@yield('meta_og_title')@else@yield('title')@endif</title>

    <!-- meta tags  -->
    <meta name="description" content="@yield('meta_description')" />
    <meta name="keywords" content="@yield('meta_keywords')" />
    @hasSection('meta_og_url')
    <link rel="canonical" href="@yield('meta_og_url')" />
    @else
    <link rel="canonical" href="{{ request()->routeIs('home') ? config('app.url') : config('app.url') . '/' . request()->path() }}" />
    @endif
    <meta property="og:title" content="@yield('meta_og_title')" />

    @hasSection('meta_og_url')
    <meta property="og:url" content="@yield('meta_og_url')" />
    @else
    <meta property="og:url" content="{{ request()->routeIs('home') ? config('app.url') : config('app.url') . '/' . request()->path() }}" />
    @endif

    <meta property="og:site_name" content="@yield('meta_og_site_name', Setting::get('site_name') ?? '')" />
    <meta property="og:image" content="@yield('meta_og_image')" />
    <meta property="og:description" content="@yield('meta_og_description')" />

    <!-- Favicon and icons -->
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('apple-touch-icon.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('favicon-32x32.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('favicon-16x16.png') }}">
    <link rel="manifest" href="{{ asset('/site.webmanifest') }}">


    <!-- External CSS libraries -->
    <link href="https://fonts.googleapis.com/" rel="preconnect">
    <link href="https://fonts.gstatic.com/" rel="preconnect" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&amp;family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&amp;family=Playfair+Display:ital,wght@0,400;0,500;0,600;0,700;0,800;0,900;1,400;1,500;1,600;1,700;1,800;1,900&amp;display=swap" rel="stylesheet">

    <!-- Vendor CSS Files -->
    <link href="{{ asset('assets/vendor/bootstrap/css/bootstrap.min.css')}}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/bootstrap-icons/bootstrap-icons.css')}}" rel="stylesheet">
    <!-- <link href="{{ asset('assets/vendor/aos/aos.css')}}" rel="stylesheet"> -->
    <link href="{{ asset('assets/vendor/glightbox/css/glightbox.min.css')}}" rel="stylesheet">
    <link href="{{ asset('assets/vendor/swiper/swiper-bundle.min.css')}}" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="{{ asset('assets/front/css/style.css')}}">
    <link rel="stylesheet" href="{{ asset('assets/front/css/smartmenu.css') }}">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
    <!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/gh/fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css" /> -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.css" />

    @yield('style')

    <style>
        .swal2-toast {
            font-size: 12px;
        }

        .main-header {
            /* position: fixed; */
            /* top: -100px; */
            left: 0;
            width: 100%;
            /* background: white; */
            /* box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); */
            transition: top 0.3s ease-in-out;
            z-index: 999;
        }

        .main-header.show {
            top: 0;
            box-shadow: 0 1px 1px rgba(0, 0, 0, 0.01);
        }

        @media (min-width: 1024px) {
            .main-header {
                /* position: fixed; */
                left: 0;
                width: 100%;
                transition: top 0.3s ease-in-out;
                z-index: 999;
            }

            .main-header.show {
                top: 0;
                box-shadow: 0 1px 1px rgba(0, 0, 0, 0.01);
            }
        }

        @media (max-width: 1023px) {
            .main-header {
                position: relative;
                box-shadow: none;
            }
        }


        .grecaptcha-badge {
            /* left: 0 !important; */
            /* right: auto !important; */
            bottom: 0;
            z-index: 9999;
        }
    </style>


</head>

<body class="index-page">

    @include('front.layouts.header')

    @yield('content')

    @include('front.layouts.footer')

    <script src="{{ asset('assets/front/js/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/vendor/bootstrap/js/bootstrap.bundle.min.js')}}"></script>
    <!-- <script src="{{ asset('assets/vendor/php-email-form/validate.js')}}"></script> -->
    <!-- <script src="{{ asset('assets/vendor/aos/aos.js')}}"></script> -->
    <script src="{{ asset('assets/vendor/glightbox/js/glightbox.min.js')}}"></script>
    <script src="{{ asset('assets/vendor/imagesloaded/imagesloaded.pkgd.min.js')}}"></script>
    <script src="{{ asset('assets/vendor/isotope-layout/isotope.pkgd.min.js')}}"></script>
    <script src="{{ asset('assets/vendor/swiper/swiper-bundle.min.js')}}"></script>

    <script src="https://cdn.jsdelivr.net/npm/smartmenus@1.1.1/dist/jquery.smartmenus.min.js"></script>
    <script src="{{ asset('assets/front/js/sweetalert2/sweetalert2.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>

    <script src="https://vadikom.github.io/smartmenus/src/jquery.smartmenus.js"></script>
    <script src="{{ asset('assets/front/js/smartmenu.js') }}" type="text/javascript"></script>
    <script src="https://cdn.jsdelivr.net/npm/@fancyapps/ui/dist/fancybox.umd.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/lazysizes/5.3.2/lazysizes.min.js" async=""></script>

    <!-- Main JS File -->
    <script src="{{ asset('assets/front/js/main.js')}}"></script>

    @yield('script')

    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let lastScrollTop = 0;
            const header = document.getElementById("main-header-1");

            window.addEventListener("scroll", function() {
                let scrollTop = window.scrollY || document.documentElement.scrollTop;

                if (scrollTop > lastScrollTop) {
                    header.classList.add("show");
                } else if (scrollTop === 0) {
                    = header.classList.remove("show");
                }

                lastScrollTop = scrollTop;
            });
        });
    </script>


</body>

</html>