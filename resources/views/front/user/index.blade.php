@extends('front.layouts.app')
@section('content')
  <!-- Page Banner Section Start -->
  <div class="page-banner-section section bg-image" data-bg="assets/images/bg/breadcrumb.png">
    <div class="container">
        <div class="row">
            <div class="col">

                <div class="page-banner text-start">
                    <h2>My Account</h2>
                    <ul class="page-breadcrumb">
                        <li><a href="index.html">Home</a></li>
                        <li>My Account</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- Page Banner Section End -->
<!--My Account section start-->
<div class="my-account-section section pt-90 pt-lg-70 pt-md-60 pt-sm-50 pt-xs-45  pb-100 pb-lg-80 pb-md-70 pb-sm-60 pb-xs-50">
    <div class="container">
        <div class="row">

            <div class="col-12">
                <div class="row">
                    <!-- My Account Tab Menu Start -->
                    <div class="col-lg-3 col-12">
                        @include('front.layouts.sidebar')
                    </div>

                    <div class="col-lg-9 col-12">

                                <div class="myaccount-content">
                                    <div class="p-2 rounded-0" style="background-color:#f56e00;">
                                      <h4 class="mb-0 text-white fw-bold">Dashboard</h4>
                                    </div>


                                    <p>Welcome, <strong>{{ Auth::user()->name }}</strong></p>


                                    <p class="mb-0">From your account dashboard. you can easily check &amp; view your
                                        recent orders, manage your shipping and billing addresses and edit your
                                        password and account details.</p>
                                </div>

                    </div>

                </div>

            </div>

        </div>
    </div>
</div>
@endsection
