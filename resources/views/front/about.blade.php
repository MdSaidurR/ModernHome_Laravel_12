@extends('front.layouts.app')
@section('content')

<!-- Page Banner Section Start -->
@foreach ( $aboutImg as $cover )
        <div class="page-banner-section section bg-image" data-bg="{{ asset('admin-assets/uploads/sliderImg/' . $cover->image) }}">
            <div class="container">
                <div class="row">
                    <div class="col">

                        <div class="page-banner text-start">
                            <h2>{{ $cover->caption }}</h2>
                            <ul class="page-breadcrumb">
                                <li><a href="index.html">Home</a></li>
                                <li>{{ $cover->caption }}</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>
@endforeach
<!-- Page Banner Section End -->
<!--About Us Area Start-->
<div class="about-us-area section pt-90 pt-lg-70 pt-md-60 pt-sm-50 pt-xs-45 pb-70 pb-lg-50 pb-md-60 pb-sm-60 pb-xs-50">
    <div class="container">
        <div class="row align-items-center">
            @foreach ($abouts as $about )
            <div class="col-lg-6 col-12">
                <!--About Us Image Start-->
                <div class="about-us-img-wrapper mb-30 mb-xs-15">
                    <div class="about-us-image img-full">
                      <a href="{{ route('blog.details', $about->slug) }}">
                         <img src="{{ asset('admin-assets/uploads/blogImg/' . $about->image) }}" alt="{{$about->alt}}">
                      </a>
                    </div>
                </div>
                <!--About Us Image End-->
            </div>
            <div class="col-lg-6 col-12">
                <!--About Us Content Start-->
                <div class="about-us-content pl-30 pl-md-0 pl-sm-0 pl-xs-0">
                    <span>{{$about->caption}}</span>
                    <h2>{{$about->title}}</h2>
                    <p>{{$about->subtitle}}</p>

                </div>
                <!--About Us Content End-->
            </div>
            @endforeach
        </div>
    </div>
</div>
  <div class="banner-section section pb-40 pb-sm-30 pb-xs-0">
           <div class="container px-3">
            <div class="section-title text-center mb-30">
               <h2>Discount for you</h2>
            </div>
            <div class="row g-4">
                <div class="col-12 col-xl-6 d-flex">
                    <div class="single-grid-product rounded-0 p-2">
                        <div class="card-body">
                            <!-- Swiper -->

                                    @foreach($special_offers as $offer)
                                    <div class="swiper-slide">
                                        <div class="text-center position-relative">
                                            <div class="product-label">
                                                @if(!empty($offer->discount) && $offer->discount > 0)
                                                <span >{{ $offer->discount }}%</span>
                                              @endif
                                            </div>
                                            <img src="{{ asset('admin-assets/uploads/products/offers/' . $offer->offerImg) }}"
                                                class="img-fluid" alt="">

                                            <div class=" product-content mt-4">
                                               <h4 class="fw-semibold">
                                                {{ $offer->name }}
                                            </h4>
                                              <p class="product-price">
                                                @if($offer->sale_price < $offer->regular_price)
                                                    <span class="discounted-price">RM{{ $offer->sale_price }}</span>
                                                    <span class="main-price discounted">RM{{ $offer->regular_price }}</span>
                                                @else
                                                <span class="discounted-price">RM{{ $offer->sale_price }}</span>
                                                @endif
                                              </p>
                                                <div class="mt-3">
                                                    <a href="{{route('product.details', $offer->slug)}}"
                                                        class="btn px-4">Shop Now</a>
                                                </div>

                                            </div>
                                        </div>
                                    </div>
                                    @endforeach


                        </div>
                    </div>
                </div>
                <div class="col-12 col-xl-6 d-flex">
                    <div class="d-flex flex-column gap-4 w-100">

                        @foreach($special_offer2 as $product)
                        <div class="single-grid-product rounded-0 p-2">
                            <div class="card-body">
                                <div class="row g-2 align-items-center">

                                    @if($loop->iteration % 2 == 1)
                                    {{-- Odd: Text Left, Image Right --}}
                                    <div class="col-12 col-md-7 order-2 order-md-1 text-center text-md-start">

                                       <div class=" product-content text-md-start" >
                                               <h4 class="fw-semibold">
                                                {{ $product->name }}

                                             </h4>
                                            <h4 class="fw-semibold text-danger">
                                              @if(!empty($product->discount) && $product->discount > 0)
                                                <span >Discount {{ $product->discount }}%</span>
                                               @endif
                                            </h4>

                                              <p class="product-price">
                                                @if($product->sale_price < $product->regular_price)
                                                    <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                                    <span class="main-price discounted">RM{{ $product->regular_price }}</span>
                                                @else
                                                <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                                @endif
                                              </p>
                                                <div class="mt-3">
                                                    <a href="{{route('product.details', $product->slug)}}"
                                                        class="btn px-4">Shop Now</a>
                                                </div>

                                            </div>
                                    </div>
                                    <div class="col-12 col-md-5 order-1 order-md-2">
                                        <img src="{{ asset('admin-assets/uploads/products/offers/' . $product->offerImg) }}"
                                            class="img-fluid rounded-0" alt="{{ $product->name }}">
                                    </div>
                                    @else
                                    {{-- Even: Image Left, Text Right --}}
                                    <div class="col-12 col-md-5">
                                        <img src="{{ asset('admin-assets/uploads/products/offers/' . $product->offerImg) }}"
                                            class="img-fluid rounded-0" alt="{{ $product->name }}">
                                    </div>
                                    <div class="col-12 col-md-7 order-2">
                                        <div class=" product-content text-md-start" >
                                               <h4 class="fw-semibold">
                                                {{ $product->name }}
                                              </h4>
                                               <h4 class="fw-semibold text-danger">
                                                @if(!empty($product->discount) && $product->discount > 0)
                                                    <span >Discount {{ $product->discount }}%</span>
                                                @endif
                                              </h4>
                                              <p class="product-price">
                                                @if($product->sale_price < $product->regular_price)
                                                    <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                                    <span class="main-price discounted">RM{{ $product->regular_price }}</span>
                                                @else
                                                <span class="discounted-price">RM{{ $product->sale_price }}</span>
                                                @endif
                                              </p>
                                                <div class="mt-3">
                                                    <a href="{{route('product.details', $product->slug)}}"
                                                        class="btn px-4">Shop Now</a>
                                                </div>

                                            </div>
                                    </div>
                                    @endif

                                </div><!-- end row -->
                            </div>
                        </div>
                        @endforeach

                    </div>
                </div>
            </div>
            <!--end row-->
        </div>
  </div>
<div class="features-section section pt-30 pt-lg-15 pt-md-0 pt-sm-0 pt-xs-15">
    <div class="container">
        <div class="row">

            <div class="col-lg-4 col-md-6">
                <!-- Single Feature Start -->
                <div class="single-feature mb-30">
                    <div class="feature-image">
                        <img src="./assets/images/icons/feature-1.png" class="img-fluid" alt="">
                    </div>
                    <div class="feature-content">
                        <h4 class="title">Free home delivery</h4>
                        <p class="short-desc">Provide free home delivery for the all product over $100 </p>
                    </div>
                </div>
                <!-- Single Feature End -->
            </div>
            <div class="col-lg-4 col-md-6">
                <!-- Single Feature Start -->
                <div class="single-feature mb-30">
                    <div class="feature-image">
                        <img src="./assets/images/icons/feature-2.png" class="img-fluid" alt="">
                    </div>
                    <div class="feature-content">
                        <h4 class="title">Quality Products</h4>
                        <p class="short-desc">We ensure the product quality that is our main goal </p>
                    </div>
                </div>
                <!-- Single Feature End -->
            </div>
            <div class="col-lg-4 col-md-6">
                <!-- Single Feature Start -->
                <div class="single-feature mb-30">
                    <div class="feature-image">
                        <img src="./assets/images/icons/feature-3.png" class="img-fluid" alt="">
                    </div>
                    <div class="feature-content">
                        <h4 class="title">3 Days Return</h4>
                        <p class="short-desc">Provide free home delivery for the all product over $100 </p>
                    </div>
                </div>
                <!-- Single Feature End -->
            </div>

        </div>
    </div>
</div>
<div class="testimonial-section section pb-80 pb-lg-60 pb-md-50 pb-sm-40 pb-xs-40">
            <div class="container">
                <div class="row">
                    <div class="col-12">
                        <div class="testimonial-wrap bg-gray-two pt-45 pb-30">
                            <div class="row justify-content-center">
                                <div class="col-lg-12">
                                    <div class="testimonial-wrapper section-space--inner">
                                        <div class="testimonial-slider-content">
                                           @foreach ($testimonials as $testi)
                                               <div class="item">
                                                <div class="row align-items-center">
                                                    <div class="col-md-5">
                                                        <div class="testimonial-image">
                                                            <img src="{{ asset('admin-assets/uploads/testimonialImg/' . $testi->main_img) }}" alt="{{$testi->name}}">
                                                        </div>
                                                    </div>
                                                    <div class="col-md-7">
                                                        <div class="testimonial testimonial-style-2 gutter-item">
                                                            <div class="testimonial-inner">
                                                                <div class="testimonial-author">
                                                                    <div class="author-thumb">
                                                                        <img src="{{ asset('admin-assets/uploads/testimonialImg/' . $testi->reviewer_img) }}" alt="{{$testi->name}}">
                                                                    </div>
                                                                    <div class="author-info">
                                                                        <h4>{{$testi->name}}</h4>
                                                                        <span>{{$testi->designation}}</span>
                                                                    </div>
                                                                </div>
                                                                <div class="testimonial-description">
                                                                    <blockquote class="testimonials-text">
                                                                        <p>“ {{$testi->comment}} ”</p>
                                                                    </blockquote>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                           @endforeach

                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>



@endsection
