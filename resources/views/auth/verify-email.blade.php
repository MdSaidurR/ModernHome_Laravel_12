@extends('front.layouts.app')
@section('content')
<div class="page-banner-section section bg-image" data-bg="{{asset('front-assets/images/bg/breadcrumb.png')}}">
    <div class="container">
        <div class="row">
            <div class="col">

                <div class="page-banner text-start">
                    <h2>Verify Email</h2>
                    <ul class="page-breadcrumb">
                        <li><a href="index.html">Home</a></li>
                        <li>Verify Email</li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>
<!-- Page Banner Section End -->
<!--Login Register section start-->
<div
    class="login-register-section section pt-90 pt-lg-70 pt-md-60 pt-sm-55 pt-xs-45  pb-70 pb-lg-50 pb-md-40 pb-sm-30 pb-xs-20">
    <div class="container">
        <div class="row">
            <div class="col-md-2 col-sm-12"></div>
            <div class="col-md-8 col-sm-12">
                <div class="customer-login-register">
                    <div class="login-form">
                        <div class="mb-4 text-muted">
                            {{ __('Before continuing, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
                        </div>

                        @if (session('status') == 'verification-link-sent')
                        <div class="alert alert-success mb-4">
                            {{ __('A new verification link has been sent to the email address you provided in your profile settings.') }}
                        </div>
                        @endif

                        <div class="mt-4 d-flex justify-content-between align-items-center">

                            {{-- Resend Verification --}}
                            <form method="POST" action="{{ route('verification.send') }}">
                                @csrf
                                <button type="submit" class="btn btn-primary">
                                    {{ __('Resend Verification Email') }}
                                </button>
                            </form>

                            {{-- Profile & Logout --}}
                            <div class="d-flex align-items-center">
                                <a href="{{ route('profile.show') }}" class="btn btn-link">
                                    {{ __('Edit Profile') }}
                                </a>

                                <form method="POST" action="{{ route('logout') }}" class="ms-2">
                                    @csrf
                                    <button type="submit" class="btn btn-link text-danger">
                                        {{ __('Log Out') }}
                                    </button>
                                </form>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
            <!--Login Form End-->
            <!--Register Form Start-->
            <div class="col-md-2 col-sm-12">

            </div>
            <!--Register Form End-->
        </div>
    </div>
</div>
@endsection
