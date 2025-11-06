@php
   use Surfsidemedia\Shoppingcart\Facades\Cart;
@endphp

<!doctype html>
<html class="no-js" lang="zxx">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title> {{ isset($productDetails) ? $productDetails->name : 'Modern Home Lifestyle – Official Website & E-Commerce Store' }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ isset($productDetails) && $productDetails->image ? asset('admin-assets/uploads/products/' . $productDetails->image) : asset('front-assets/images/logo.jpg') }}">



    <!-- SEO Meta Tags -->
    <meta name="description" content="{{ isset($productDetails) ? strip_tags(Str::limit($productDetails->short_description, 160)) : 'Modern Home Lifestyle offers premium wooden furniture crafted with quality, elegance, and sustainability. Shop stylish home and office furniture online for modern living.' }}">
    <meta name="keywords" content="wooden furniture, modern furniture, home decor, eco-friendly furniture, luxury furniture, living room, dining set, bedroom furniture, online furniture store, Modern Home Lifestyle">
    <meta name="author" content="Modern Home Lifestyle">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <!-- Open Graph (Facebook & LinkedIn) -->
    <meta property="og:title" content="{{ isset($productDetails) ? $productDetails->name : 'Modern Home Lifestyle – Official Website & E-Commerce Store' }}">
    <meta property="og:description" content="{{ isset($productDetails) ? strip_tags(Str::limit($productDetails->short_description, 160)) : 'Modern Home Lifestyle offers premium wooden furniture crafted with quality, elegance, and sustainability. Shop stylish home and office furniture online for modern living.' }}">
    <meta property="og:image" content="{{ isset($productDetails) && $productDetails->image ? asset('main/public/admin-assets/uploads/products/' . $productDetails->image) : asset('front-assets/images/logo.jpg') }}">
    <meta property="og:url" content="https://demo.modernhome4u.com/">
    <meta property="og:type" content="website">

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="{{ isset($productDetails) ? $productDetails->name : 'Modern Home Lifestyle – Official Website & E-Commerce Store' }}">
    <meta name="twitter:description" content="{{ isset($productDetails) ? strip_tags(Str::limit($productDetails->short_description, 160)) : 'Modern Home Lifestyle offers premium wooden furniture crafted with quality, elegance, and sustainability. Shop stylish home and office furniture online for modern living.' }}">
    <meta name="twitter:image" content="{{ isset($productDetails) && $productDetails->image ? asset('main/public/admin-assets/uploads/products/' . $productDetails->image) : asset('front-assets/images/logo.jpg') }}">

    <!-- CSS Files -->
    <link rel="stylesheet" href="{{ asset('front-assets/css/vendor/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/css/vendor/iconfont.min.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/css/vendor/helper.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/css/plugins/plugins.css') }}">
    <link rel="stylesheet" href="{{ asset('front-assets/css/style.css') }}">

    <!-- Font Awesome -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

    <!-- jQuery -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.7.1/jquery.min.js" integrity="sha512-v2CJ7UaYy4JwqLDIrZUI/4hqeoQieOmAZNXBeQyjo21dadnwR+8ZaIJVT8EE2iyI61OV8e6M8PP2/4hpQINQ/g==" crossorigin="anonymous" referrerpolicy="no-referrer"></script>

    <!-- Modernizr -->
    <script src="{{ asset('front-assets/js/vendor/modernizr-2.8.3.min.js') }}"></script>

    <style>
        @media (max-width: 576px) {
  #main-wrapper {
    padding-left: 10px !important;
    padding-right: 10px !important;
  }
}
    </style>

</head>

<body>

    <div id="main-wrapper">

        <!--Header section start-->
        <header class="header header-transparent header-sticky  d-lg-block d-none">
            <div class="header-deafult-area">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-xl-3 col-lg-2 col-md-4 col-12">
                            <!--Logo Area Start-->
                            <div class="logo-area">
                                <a href="{{route('front.home')}}"><img src="{{ asset('front-assets/images/logo.jpg') }}" alt="Modern Home Lifestyle" style="max-width:80px;"></a>
                            </div>
                            <!--Logo Area End-->
                        </div>
                        <div class="col-xl-6 col-lg-6 col-md-4 d-none d-lg-block col-12">
                            <!--Header Menu Area Start-->
                            <div class="header-menu-area text-center">
                                <nav class="main-menu">
                                    <ul>
                                     <li><a href="{{route('front.home')}}">Home</a></li>
                                        <li><a href="{{route('front.shop')}}">Shop</a></li>
                                        <li><a href="{{route('blog.page')}}">Blog</a>
                                        </li>
                                        <li><a href="{{ route('front.about') }}">About</a></li>
                                        <li><a href="{{ route('front.contact') }}">Contact</a></li>
                                    </ul>
                                </nav>
                            </div>
                            <!--Header Menu Area End-->
                        </div>
                        <div class="col-xl-3 col-lg-4 col-md-5 col-12">
                            <!--Header Search And Mini Cart Area Start-->
                            <div class="header-search-cart-area">
                                <ul>

                                     <li><a href="{{ route('front.search') }}" data-toggle="tooltip" title="Search"><i class="flaticon-magnifying-glass"></i></a></li>
                                     <li class="currency-menu"><a href="{{ route('login') }}" data-toggle="tooltip" title="My Account"><i class="flaticon-user"></i></a></li>

                                    <li class="mini-cart">
                                        <a href="{{ route('cart.index') }}" data-toggle="tooltip" title="My Cart">
                                            <i class="flaticon-shopping-cart"></i>
                                            @if (Cart::instance('cart')->count() > 0)
                                                <span class="mini-cart-total">
                                                    RM
                                                    {{ number_format(
                                                        (float) str_replace(',', '', Cart::instance('cart')->total())
                                                        + session('delivery_charge', 99),
                                                        2
                                                    ) }}
                                                    ({{ Cart::instance('cart')->count() }})
                                                </span>
                                            @endif
                                        </a>
                                    </li>
                                </ul>
                            </div>
                            <!--Header Search And Mini Cart Area End-->
                        </div>
                    </div>
                </div>
            </div>
        </header>
        <!--Header section end-->

        <!--Header Mobile section start-->
        <header class="header-mobile d-block d-lg-none">
            <div class="header-bottom menu-right">
                <div class="container">
                    <div class="row">
                        <div class="col-12">
                            <div class="header-mobile-navigation d-block d-lg-none">
                                <div class="row align-items-center">
                                    <div class="col-6 col-md-6">
                                        <div class="header-logo">
                                          <a href="{{route('front.home')}}">
                                            <img src="{{ asset('front-assets/images/logo.jpg') }}" alt="Modern Home Lifestyle" style="max-width:80px;">
                                        </a>
                                        </div>
                                    </div>
                                    <div class="col-6 col-md-6">
                                        <div class="mobile-navigation text-end">
                                            <div class="header-icon-wrapper">
                                                <ul class="icon-list justify-content-end">
                                                    <li>
                                                        <div class="header-cart-icon">
                                                            <a href="{{route('cart.index')}}"><i class="flaticon-shopping-cart"></i></a>
                                                        </div>
                                                    </li>
                                                    <li>
                                                        <a href="javascript:void(0)" class="mobile-menu-icon" id="mobile-menu-trigger"><i class="fa fa-bars"></i></a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!--Mobile Menu start-->
                    <div class="row">
                        <div class="col-12 d-flex d-lg-none">
                            <div class="mobile-menu"></div>
                        </div>
                    </div>
                    <!--Mobile Menu end-->

                </div>
            </div>
        </header>
        <!--Header Mobile section end-->

        <!-- Offcanvas Menu Start -->
        <div class="offcanvas-mobile-menu d-block d-lg-none" id="offcanvas-mobile-menu">
            <a href="javascript:void(0)" class="offcanvas-menu-close" id="offcanvas-menu-close-trigger">
                <i class="fa fa-times"></i>
            </a>

            <div class="offcanvas-wrapper">

                <div class="offcanvas-inner-content">
                    <div class="offcanvas-mobile-search-area" style="background-color: #f99f1d;">
                        <h4 class="p-1 fw-bold fst-italic text-uppercase" style="margin-top:3px;">Modern Home Lifestyle</h4>
                    </div>
                    <nav class="offcanvas-navigation">
                        <ul>
                            <li><a href="{{route('front.search')}}"><i class="fa fa-search"></i></a></li>
                            <li><a href="{{route('front.home')}}">Home</a></li>

                            <li class="menu-item-has-children"><a href="{{route('front.shop')}}">Shop</a>

                            </li>
                            <li><a href="{{route('blog.page')}}">Blog</a>

                            </li>
                            <li class="menu-item-has-children"><a href="{{ route('front.contact') }}">Contact</a>
                            </li>
                            <li class="menu-item-has-children"><a href="{{ route('login') }}">Login</a>
                            </li>

                        </ul>
                    </nav>


                </div>
            </div>

        </div>
        <!-- Offcanvas Menu End -->

        <!-- main-search start -->
        <div class="main-search-active">
            <div class="sidebar-search-icon">
                <button class="search-close"><i class="fa fa-times"></i></button>
            </div>
            <div class="sidebar-search-input">
                <form action="#">
                    <div class="form-search">
                        <input id="search" class="input-text" value="" placeholder="" type="search">
                        <button>
                            <i class="fa fa-search"></i>
                        </button>
                    </div>
                </form>
                <p class="form-description">Hit enter to search or ESC to close</p>
            </div>
        </div>
        <!-- main-search start -->
         <main >
            @yield('content')
         </main>

        <!-- main-search start -->
        <div class="newsletter-section section bg-gray-two pt-100 pt-lg-80 pt-md-70 pt-sm-60 pt-xs-50 pb-95 pb-lg-75 pb-md-65 pb-sm-60 pb-xs-50">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6">
                        <div class="newsletter-content">
                            <h2>Subscribe Our Newsletter</h2>
                            <p>Subscribe Today for free and save 10% on your first purchase.</p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                       <div class="newsletter-wrap">


                            <!-- Newsletter Form -->
                            <div class="newsletter-form">
                                <form id="subscribeForm" class="mc-form" action="{{ route('user.subscribe') }}" method="POST">
                                    @csrf
                                    <input type="email" id="email" name="email"
                                        class="form-control @error('email') is-invalid @enderror"
                                        value="{{ old('email') }}"
                                        placeholder="Enter Your Email Address Here..." required>


                                    <button type="submit">SUBSCRIBE!</button>
                                </form>
                                <script>
                                $(document).ready(function() {
                                    $('#subscribeForm').submit(function(e) {
                                        e.preventDefault(); // Prevent default page reload

                                        var formData = $(this).serialize(); // Serialize form data

                                        $.ajax({
                                            url: $(this).attr('action'),
                                            method: 'POST',
                                            data: formData,
                                            dataType: 'json',
                                            success: function(response) {
                                                // Always show the message
                                                alert(response.message);

                                                if (response.success) {
                                                    $('#subscribeForm')[0].reset(); // Reset only on success
                                                }
                                            },
                                            error: function(xhr) {
                                                let errorMessage = "An error occurred. Please try again.";

                                                if (xhr.responseJSON && xhr.responseJSON.message) {
                                                    errorMessage = xhr.responseJSON.message;
                                                } else if (xhr.responseJSON && xhr.responseJSON.errors) {
                                                    let errors = xhr.responseJSON.errors;
                                                    errorMessage = Object.values(errors).flat().join('\n');
                                                }

                                                alert(errorMessage);
                                            }
                                        });
                                    });
                                });
                                </script>
                            </div>

                            <!-- Mailchimp Alerts (Optional, not used here but kept for design) -->
                            <div class="mailchimp-alerts">
                                <div class="mailchimp-submitting"></div>
                                <div class="mailchimp-success"></div>
                                <div class="mailchimp-error"></div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <!-- Newsletter Section End -->
        <!--Footer section start-->
        <footer class="footer-section section" style="background-color: #f99f1d">

            <!--Footer Top start-->
            <div class="footer-top section pt-100 pt-lg-80 pt-md-70 pt-sm-60 pt-xs-50 pb-55 pb-lg-35 pb-md-25 pb-sm-15 pb-xs-10">
                <div class="container">
                    <div class="row">

                        <!--Footer Widget start-->
                        <div class="footer-widget col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-40 mb-xs-35">
                            <h4 class="title"><span class="text">Opening Time</span></h4>
                            <p class="mb-15">Mon – Fri: 8AM – 10PM</p>
                            <p class="mb-15">Sat: 9AM-8PM</p>
                            <p class="mb-15">Sun: Closed</p>
                            <h4 class="opeaning-title">We Work All The Holidays</h4>
                        </div>
                        <!--Footer Widget end-->


                        <!--Footer Widget start-->
                        <div class="footer-widget col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-40 mb-xs-35">
                            <h4 class="title"><span class="text">Quick Link</span></h4>
                            <ul class="ft-menu">
                                <li><a href="{{ route('login') }}">My account</a></li>
                                <li><a href="{{ route('order.tracking') }}">Order Tracking</a></li>
                                <li><a href="{{ route('shipping.policy') }}">Shipping Policy</a></li>
                            </ul>
                        </div>
                        <!--Footer Widget end-->

                        <!--Footer Widget start-->
                        <div class="footer-widget col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-40 mb-xs-35">
                            <h4 class="title"><span class="text">Information</span></h4>
                            <ul class="ft-menu">
                                <li><a href="{{ route('front.about') }}">About Us</a></li>
                                <li><a href="{{ route('taxes.fees') }}">Taxes & Fees</a></li>
                                <li><a href="{{ route('refund.policy') }}">Refund Policy</a></li>
                            </ul>
                        </div>
                        <!--Footer Widget end-->

                        <!--Footer Widget start-->
                        <div class="footer-widget text-lg-end text-start col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12 mb-40 mb-xs-35">
                            <h2>Modern Home <br>Life Style</h2>
                            <p class="contact-text">info@modernhome4u.com</p>
                            <p class="contact-text">+012-508 3433</p>
                        </div>
                        <!--Footer Widget end-->
                    </div>
                </div>
            </div>
            <!--Footer Top end-->

            <!--Footer bottom start-->
            <div class="footer-bottom section">
                <div class="container">
                    <div class="row no-gutters">
                        <div class="col-12 ft-border pt-25 pb-25">
                            <div class="row justify-content-between align-items-center">
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="copyright text-start">
                                        <p class="copyright">&copy; 2025 <strong>Modern Home4u</strong> </p>
                                    </div>
                                </div>
                                <div class="col-lg-6 col-md-6 col-sm-12">
                                    <div class="payment-getway text-lg-end text-center">
                                       <ul class="list-inline social-icons">
                                        <li class="list-inline-item">
                                        <a href="https://www.facebook.com/modernhomelifestyle1"  target="_blank" class="facebook" aria-label="Facebook">
                                            <i class="fa-brands fa-facebook-f"></i>
                                        </a>
                                        </li>
                                        <li class="list-inline-item">
                                        <a href="https://www.instagram.com/modernhomelifestyle.sdn.bdh/"  target="_blank" class="instagram" aria-label="Instagram">
                                            <i class="fa-brands fa-instagram"></i>
                                        </a>
                                        </li>
                                        <li class="list-inline-item">
                                        <a href="#"  target="_blank" class="tiktok" aria-label="TikTok">
                                            <i class="fa-brands fa-tiktok"></i>
                                        </a>
                                        </li>
                                       </ul>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--Footer bottom end-->

        </footer>

    </div>

    <!-- Placed js at the end of the document so the pages load faster -->

    <!-- All jquery file included here -->
    <script src="{{asset('front-assets/js/vendor/jquery-1.12.4.min.js')}}"></script>
    <script src="https://maps.google.com/maps/api/js?sensor=false&libraries=geometry&v=3.22&key=AIzaSyDAq7MrCR1A2qIShmjbtLHSKjcEIEBEEwM"></script>
    <script src="{{asset('front-assets/js/vendor/bootstrap.min.js')}}"></script>
    <script src="{{asset('front-assets/js/plugins/plugins.js')}}"></script>
    <script src="{{asset('front-assets/js/main.js')}}"></script>
    <script>
    $(document).ready(function(){
    $('[data-toggle="tooltip"]').tooltip();
    });
    </script>

</body>
@yield('scripts')
</html>
