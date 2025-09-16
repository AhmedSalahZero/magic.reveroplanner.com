<!doctype html>
<html lang="en">

<head>
    <!-- Required meta tags -->
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="{{asset('bootstrap.min.css')}}">
    <link rel="stylesheet" href="{{ url('assets/main1.css') }}">
    <style>
        .green_bold_underline {
            color: rgb(3, 102, 3);
            font-weight: bold;
            text-decoration: underline;
        }

    </style>
    @if (app()->getLocale() == 'ar')
    <link rel="stylesheet" href="{{ url('assets/main_ar.css') }}">
    @endif
    {{-- <link rel="stylesheet" href="{{url('assets/fontawesome-free-5.15.1')}}"> --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.1/css/all.min.css" integrity="sha512-+4zCK9k+qNFUR5X+cKL9EIR+ZOhtIloNl9GIKS57V1MyNsYpYcUrUeQc9vNfzsWfV28IaLL3i96P9sdNyeRssA==" crossorigin="anonymous" />

    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-RBYHRN8S7Y" </script>
        > <script>window.dataLayer = window.dataLayer || [];function gtag(){dataLayer.push(arguments);}gtag('js', new Date());

gtag('config', 'G-RBYHRN8S7Y');

    </script>

    @yield('css')
    <title>Revero Magic Sheet Application</title>
</head>

<body>
    <div class="container2 lang-{{ app()->getLocale() }}">
        <div class="login global">
            <div class="loginInner ">
                <div class="d-flex align-items-center header">

                    <div class="flex-row ">
                        <img src="{{ asset('assets/images/logo2.jpg') }}" class=" revero-logo">
                        @yield('header_components')
                        @auth
                        {{-- Home --}}
                        <a title="{{ __('Home') }}" class="logout" href="{{ route('home') }}"><i class="fas fa-home"></i></a>
                        {{-- ContactUs --}}
                        <a title="{{ __('ContactUs') }}" class="logout" href="{{ route('ContactUs') }}"><i class="fas fa-file-signature"></i></a>
                        @endauth
                        {{-- Language Switcher --}}
                        <?php $current = '/' . app()->getLocale();
                        $next_lang = $current == '/en' ? '/ar' : '/en';?>
                        <a title="{{ strtoupper(str_replace('/', '', $next_lang)) }}" href="{{ url(str_replace($current, $next_lang, Request::fullUrl())) }}" class="logout">{{ $current == '/en' ?  strtoupper(str_replace('/', '', $current))  :  'عربي'   }}</a>
                        @auth
                        @if (Auth::user()->email == 'mahmoud.youssef@squadbcc.com')
                        {{-- All Users Projects --}}
                        <a title="{{ __('All Users Projects') }}" class="logout" href="{{ route('all.users.projects') }}"><i class="fas fa-align-justify"></i></a>
                        @endif
                        @endauth
                    </div>
                    {{-- Login --}}
                    @guest
                    <a title="{{ __('Login') }}" class="ml-auto p2 logout" href="{{ route('login') }}"><i class="fas fa-sign-in-alt"></i> {{ __('Login') }}</a>
                    @endguest
                    {{-- Logout --}}
                    @auth
                    <a class="ml-auto p2 logout" href="{{ LaravelLocalization::localizeUrl('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"><i class="fas fa-sign-out-alt "></i> {{ __('Logout') }}
                    </a>
                    <form id="logout-form" action="{{ route('logout') }}" method="POST" style="display: none;">
                        {{ csrf_field() }}
                    </form>
                    @endauth
                </div>
                <div class="clearfix"></div>

                @yield('content')
                <div class="clearfix"></div>
            </div>
        </div>
    </div>
    <!-- Optional JavaScript; choose one of the two! -->

    <!-- Option 1: jQuery and Bootstrap Bundle (includes Popper) -->
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js" integrity="sha384-DfXdz2htPH0lsSSs5nCTpuj/zy4C+OGpamoFVy38MVBnE+IbbVYUew+OrCXaRkfj" crossorigin="anonymous">
    </script>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="{{asset('bootstrap.min.js')}}">
    </script>


    @yield('script')

</body>

</html>
