@extends('front.layouts.app')
@section('content')

        <div class="page-banner-section section bg-image" data-bg="{{asset('front-assets/images/cover/2.jpg')}}">
            <div class="container">
                <div class="row">
                    <div class="col">

                        <div class="page-banner text-start">
                            <h2>Register</h2>
                            <ul class="page-breadcrumb">
                                <li><a href="index.html">Home</a></li>
                                <li>Register</li>
                            </ul>
                        </div>

                    </div>
                </div>
            </div>
        </div>
        <div class="login-register-section section pt-90 pt-lg-70 pt-md-60 pt-sm-55 pt-xs-45  pb-70 pb-lg-50 pb-md-40 pb-sm-30 pb-xs-20">
            <div class="container">
                <div class="row">
                    <!--Login Form Start-->
                    <div class="col-md-6 col-sm-12">
                        <div class="customer-login-register">
                            <div class="form-login-title">
                                <h2>Login</h2>
                                 <p>Don't have an account yet? <a href="{{route('register')}}"
                                class="text-decoration-underline link-body-emphasis">Sign Up</a></p>
                            </div>
                            <div class="login-form">
                            <form method="POST" action="{{ route('login') }}">
                                @csrf

                                <div class="form-fild">
                                    <p>
                                        <label for="email">Email <span class="required">*</span></label>
                                    </p>
                                    <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" />
                                    @error('email')
                                        <span class="text-danger text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="form-fild mt-4">
                                    <p>
                                        <label for="password">Password <span class="required">*</span></label>
                                    </p>
                                    <input id="password" type="password" name="password" required autocomplete="current-password" />
                                    @error('password')
                                        <span class="text-red-500 text-sm">{{ $message }}</span>
                                    @enderror
                                </div>

                                <div class="login-submit mt-4 flex items-center justify-between">
                                    <button type="submit" class="btn">Login</button>
                                    <label for="remember_me" class="flex items-center gap-2">
                                        <input id="remember_me" class="checkbox" type="checkbox" name="remember"
                                            {{ old('remember') ? 'checked' : '' }} />
                                        <span>Remember me</span>
                                    </label>
                                </div>
                                 <div class="lost-password mt-3 flex flex-col gap-2">

                                        <a href="{{ route('password.request') }}">Lost your password?</a>

                                </div>
                            </form>

                            </div>
                        </div>
                    </div>
                    <!--Login Form End-->
                    <!--Register Form Start-->
                    <div class="col-md-6 col-sm-12">

                    </div>
                    <!--Register Form End-->
                </div>
            </div>
        </div>
@endsection
