@php
    use App\Models\Setting;

    $setting = Setting::first();

    $siteLogo = $setting && $setting->logo
        ? asset($setting->logo)
        : asset('assets/images/logo_orange.png');

    $siteFavicon = $setting && $setting->favicon
        ? asset($setting->favicon)
        : asset('assets/images/fav.ico');

    $siteEmail = $setting->email ?? 'hi.avitex@gmail.com';
    $sitePhone = $setting->phone ?? '1-555-678-888';

    $facebook = $setting->facebook ?? null;
    $twitter = $setting->twitter ?? null;
    $instagram = $setting->instagram ?? null;
    $tiktok = $setting->tiktok ?? null;

    $footerText = $setting->footer_text ?? 'Sign up to get the latest news and events. We promise no spam.';
@endphp

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>{{ $seo->meta_title ?? 'Home Inspiration' }}</title>

<meta name="description" content="{{ $seo->meta_description ?? '' }}">
<meta name="keywords" content="{{ $seo->meta_keywords ?? '' }}">

<link rel="canonical" href="{{ $seo->canonical_url ?? url()->current() }}">

@if(isset($seo) && $seo->is_indexed == 1)
    <meta name="robots" content="index, follow">
@else
    <meta name="robots" content="noindex, nofollow">
@endif

    <link rel="shortcut icon" href="{{ $siteFavicon }}">

    <link rel="stylesheet" href="{{ asset('assets/css/swiper-bundle.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/slick.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/icomoon/style.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/output-tailwind.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/dist/output-scss.css') }}">

    <style>
        .menu_icons {
            display: none !important;
        }

        @media (min-width: 1024px) {
            .menu_icons {
                display: none !important;
            }
        }
    </style>
</head>

<body>

<header id="header" class="header relative z-[2]">

    <div class="top_nav h-11 bg-dark text-white">
        <div class="container h-full">
            <div class="top_nav_inner flex items-center justify-between h-full">

                <ul class="top_nav_info flex items-center gap-6">
                    <li class="info_item inline-flex items-center gap-2 max-md:hidden">
                        <span class="ph ph-map-pin"></span>
                        <span class="caption1">268 St, East Chicago, IN 46312, US</span>
                    </li>

                    <li class="info_item inline-flex items-center gap-2 max-[400px]:hidden">
                        <span class="ph ph-alarm"></span>
                        <span class="caption1">8:00am : 10:00pm Mon Sun</span>
                    </li>
                </ul>

              <ul class="top_nav_social flex items-center">

    @if($facebook)
        <li class="social_item">
            <a href="{{ $facebook }}" class="social_link flex items-center justify-center w-9 h-9" target="_blank">
                <span class="ph ph-facebook-logo text-xl"></span>
                <span class="blind">link facebook</span>
            </a>
        </li>
    @endif

    @if($instagram)
        <li class="social_item">
            <a href="{{ $instagram }}" class="social_link flex items-center justify-center w-9 h-9" target="_blank">
                <span class="ph ph-instagram-logo text-xl"></span>
                <span class="blind">link instagram</span>
            </a>
        </li>
    @endif

    @if($twitter)
        <li class="social_item">
            <a href="{{ $twitter }}" class="social_link flex items-center justify-center w-9 h-9" target="_blank">
                <span class="ph ph-x-logo text-xl"></span>
                <span class="blind">link x</span>
            </a>
        </li>
    @endif

    @if($tiktok)
        <li class="social_item">
            <a href="{{ $tiktok }}" class="social_link flex items-center justify-center w-9 h-9" target="_blank">
                <span class="ph ph-tiktok-logo text-xl"></span>
                <span class="blind">link tiktok</span>
            </a>
        </li>
    @endif

</ul>

            </div>
        </div>
    </div>

    <div class="header_main sm:h-25 h-20 bg-white">
        <div class="container flex items-center justify-between h-full">

            <h1>
                <a href="{{ asset('/') }}" class="logo flex items-center gap-3">
                    <img src="{{ $siteLogo }}" class="flex-shrink-0 w-10" alt="logo">
                    <strong class="heading4">Hadiman</strong>
                </a>
            </h1>

            <ul class="header_info flex items-center xl:gap-15 gap-5">

                <li>
                    <a href="tel:{{ preg_replace('/\s+/', '', $sitePhone) }}" class="flex items-center gap-3 group">
                        <span class="flex items-center justify-center sm:w-14 w-12 sm:h-14 h-12 border-2 border-orange duration-400 group-hover:bg-orange group-hover:text-white">
                            <span class="ph ph-phone-call sm:text-3xl text-2xl"></span>
                        </span>

                        <div class="max-lg:hidden">
                            <span class="text-variant1">Call Us Now:</span>
                            <strong class="heading6 block mt-0.5">{{ $sitePhone }}</strong>
                        </div>
                    </a>
                </li>

                <li class="flex items-center gap-3">
                    <a href="mailto:{{ $siteEmail }}" class="flex items-center gap-3 group">
                        <span class="flex items-center justify-center sm:w-14 w-12 sm:h-14 h-12 border-2 border-orange duration-400 group-hover:bg-orange group-hover:text-white">
                            <span class="ph ph-envelope sm:text-3xl text-2xl"></span>
                        </span>

                        <div class="max-lg:hidden">
                            <span class="text-variant1">Email Address</span>
                            <strong class="heading6 block mt-0.5">{{ $siteEmail }}</strong>
                        </div>
                    </a>
                </li>

                <li class="max-sm:hidden">
                    <a href="{{ asset('/contact') }}" class="btn">Request an estimate</a>
                </li>

            </ul>
        </div>
    </div>

    <div class="menu_main h-15 border-t border-outline">
        <div class="container flex items-center justify-between h-full bg-white">

            <button class="menu_icons_btn js_btn_open_popup lg:hidden" data-popup="popup_menu_mobile">
                <span class="ph ph-list text-2xl"></span>
                <span class="blind">button menu mobile</span>
            </button>

            <ul class="menu flex items-center gap-10 h-full max-lg:hidden">

                <li class="menu_item h-full relative">
                    <a href="{{ asset('/') }}" class="menu_link inline-flex items-center gap-1 h-full">
                        <span class="has_line txt-button">Home</span>
                    </a>
                </li>

                <li class="menu_item h-full relative">
                    <a href="{{ asset('/about-us') }}" class="menu_link inline-flex items-center gap-1 h-full">
                        <span class="has_line txt-button">About Us</span>
                    </a>
                </li>

                <li class="menu_item h-full relative">
                    <a href="{{ asset('/service') }}" class="menu_link inline-flex items-center gap-1 h-full">
                        <span class="has_line txt-button">Services</span>
                        <span class="ph-bold ph-caret-down mt-0.5 text-xs"></span>
                    </a>
                </li>

                <li class="menu_item h-full relative">
                    <a href="{{ asset('/blogs') }}" class="menu_link inline-flex items-center gap-1 h-full">
                        <span class="has_line txt-button">Blogs</span>
                    </a>
                </li>

                <li class="menu_item h-full relative">
                    <a href="{{ asset('/contact') }}" class="menu_link inline-flex items-center gap-1 h-full">
                        <span class="has_line txt-button">Contact</span>
                    </a>
                </li>

            </ul>

            <ul class="menu_icons">
                <li class="menu_icons_item inline-block align-middle max-lg:hidden">
                    <button class="menu_icons_btn js_btn_open_popup" data-popup="popup_search">
                        <span class="ph ph-magnifying-glass text-2xl"></span>
                        <span class="blind">button search</span>
                    </button>
                </li>
            </ul>

        </div>
    </div>

</header>

@yield('Content')

<footer class="footer sm:pt-20 pt-12 bg-dark text-white">
    <div class="container flex flex-wrap justify-between gap-10">

        <div class="footer_info md:w-1/4 w-full">

            <h1>
                <a href="{{ asset('/') }}" class="footer_logo flex items-center gap-3">
                    <img src="{{ $siteLogo }}" class="flex-shrink-0 w-10" alt="logo">
                    <strong class="heading4">Hadiman</strong>
                </a>
            </h1>

            <div class="footer_map mt-7">
                <div class="flex items-center gap-2 pb-2">
                    <span class="ph ph-map-pin text-2xl"></span>
                    <span>268 St, East Chicago, IN 46312, US</span>
                </div>
            </div>

            <div class="footer_mail flex flex-wrap items-center gap-2 mt-4">
                <span class="ph ph-envelope text-2xl"></span>
                <span>{{ $siteEmail }}</span>
            </div>

            <div class="footer_time mt-4">
                <span class="block pb-1 text-variant2">Opening Times:</span>
                <span>Mon Fri: 9am 5pm</span>
                <span>Weekend: 10am 4pm</span>
            </div>

           <ul class="footer_social flex flex-wrap items-center gap-3 mt-7">

    @if($facebook)
        <li class="social_item">
            <a href="{{ $facebook }}" class="social_link flex items-center justify-center w-10 h-10 border border-white border-opacity-10 rounded-full text-white duration-400 hover:bg-white hover:text-orange" target="_blank">
                <span class="ph ph-facebook-logo text-xl"></span>
                <span class="blind">link facebook</span>
            </a>
        </li>
    @endif

    @if($instagram)
        <li class="social_item">
            <a href="{{ $instagram }}" class="social_link flex items-center justify-center w-10 h-10 border border-white border-opacity-10 rounded-full text-white duration-400 hover:bg-white hover:text-orange" target="_blank">
                <span class="ph ph-instagram-logo text-xl"></span>
                <span class="blind">link instagram</span>
            </a>
        </li>
    @endif

    @if($twitter)
        <li class="social_item">
            <a href="{{ $twitter }}" class="social_link flex items-center justify-center w-10 h-10 border border-white border-opacity-10 rounded-full text-white duration-400 hover:bg-white hover:text-orange" target="_blank">
                <span class="ph ph-x-logo text-xl"></span>
                <span class="blind">link x</span>
            </a>
        </li>
    @endif

    @if($tiktok)
        <li class="social_item">
            <a href="{{ $tiktok }}" class="social_link flex items-center justify-center w-10 h-10 border border-white border-opacity-10 rounded-full text-white duration-400 hover:bg-white hover:text-orange" target="_blank">
                <span class="ph ph-tiktok-logo text-xl"></span>
                <span class="blind">link tiktok</span>
            </a>
        </li>
    @endif

</ul>

        </div>

        <div class="footer_content md:w-2/3 w-full">

            <div class="footer_newsletter flex max-lg:flex-col gap-15 gap-y-6 pb-10 border-b border-white border-opacity-10">
                <h4 class="heading4">Subscribe <br class="max-lg:hidden">Newsletter</h4>

                <div class="w-full">
                    <form class="flex w-full">
                        <input type="email" placeholder="Enter your e mail" class="caption1 w-full h-14 px-6 border border-white border-opacity-10 duration-300 focus:border-white" required>
                        <button type="submit" class="btn flex-shrink-0 h-fit hover:bg-white">Subscribe</button>
                    </form>

                    <p class="mt-4 text-variant2">{{ $footerText }}</p>
                </div>
            </div>

            <div class="footer_nav flex max-xl:flex-wrap justify-between gap-10 gap-y-6 mt-10">

                <div class="footer_nav_area max-sm:w-full">
                    <strong class="footer_nav_heading txt-label max-sm:hidden">About</strong>

                    <button type="button" class="footer_nav_btn btn_toggle flex items-center justify-between relative w-full py-2 border-b border-variant1 text-lg font-bold uppercase sm:hidden">
                        <span>About</span>
                        <span class="ph ph-plus"></span>
                        <span class="ph ph-minus absolute top-1/2 right-0 -translate-y-1/2"></span>
                    </button>

                    <ul class="footer_nav_list flex flex-col gap-2 mt-3">
                        <li><a href="{{ asset('/about-us') }}" class="footer_nav_link has_line line_white capitalize text-variant2 hover:text-white duration-300">About Us</a></li>
                        <li><a href="{{ asset('/service') }}" class="footer_nav_link has_line line_white capitalize text-variant2 hover:text-white duration-300">Services</a></li>
                        <li><a href="{{ asset('/contact') }}" class="footer_nav_link has_line line_white capitalize text-variant2 hover:text-white duration-300">Contact Us</a></li>
                        <li><a href="{{ asset('/privacy') }}" class="footer_nav_link has_line line_white capitalize text-variant2 hover:text-white duration-300">Privacy Policy</a></li>
                    </ul>
                </div>

                <div class="footer_nav_area max-sm:w-full">
                    <strong class="footer_nav_heading txt-label max-sm:hidden">Quick Links</strong>

                    <button type="button" class="footer_nav_btn btn_toggle flex items-center justify-between relative w-full py-2 border-b border-variant1 text-lg font-bold uppercase sm:hidden">
                        <span>Quick Links</span>
                        <span class="ph ph-plus"></span>
                        <span class="ph ph-minus absolute top-1/2 right-0 -translate-y-1/2"></span>
                    </button>

                    <ul class="footer_nav_list flex flex-col gap-2 mt-3">
                        <li><a href="{{ asset('/blogs') }}" class="footer_nav_link has_line line_white capitalize text-variant2 hover:text-white duration-300">Blogs</a></li>
                        <li><a href="{{ asset('/service') }}" class="footer_nav_link has_line line_white capitalize text-variant2 hover:text-white duration-300">Our Services</a></li>
                        <li><a href="{{ asset('/about-us') }}" class="footer_nav_link has_line line_white capitalize text-variant2 hover:text-white duration-300">Company</a></li>
                        <li><a href="{{ asset('/contact') }}" class="footer_nav_link has_line line_white capitalize text-variant2 hover:text-white duration-300">Contact</a></li>
                    </ul>
                </div>

                <div class="footer_nav_area max-md:w-full">
                    <strong class="footer_nav_heading txt-label">Get a Free Estimate Today!</strong>
                    <p class="footer_nav_desc mt-3 text-variant2">Call us for a cost estimate over the phone</p>
                    <h5 class="footer_nav_contact heading5 mt-4">{{ $sitePhone }}</h5>
                    <a href="{{ asset('/contact') }}" class="btn mt-4">Request an estimate</a>
                </div>

            </div>
        </div>

        <div class="footer_bottom flex items-center justify-between max-sm:flex-col gap-2 w-full mt-5 py-4 border-t border-white border-opacity-10">
            <p class="copyright text-variant2 text-center">
                Copyright © {{ date('Y') }} Hadiman. <br class="xs:hidden">All rights reserved
            </p>

            <div class="footer_bottom_link flex items-center gap-2.5">
                <a class="text-variant2 hover:underline hover:text-white" href="{{ asset('/service') }}">Terms Of Services</a>
                <span class="text-white opacity-10">|</span>
                <a class="text-variant2 hover:underline hover:text-white" href="{{ asset('/privacy') }}">Privacy Policy</a>
            </div>
        </div>

    </div>
</footer>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<script src="{{ asset('assets/js/jquery.min.js') }}"></script>
<script src="{{ asset('assets/js/phosphor-icons.js') }}"></script>
<script src="{{ asset('assets/js/scrollSmooth.min.js') }}"></script>
<script src="{{ asset('assets/js/swiper-bundle.min.js') }}"></script>
<script src="{{ asset('assets/js/slick.min.js') }}"></script>
<script src="{{ asset('assets/js/countUp.min.js') }}"></script>
<script src="{{ asset('assets/js/main.js') }}"></script>

</body>
</html>
