@extends('front.layouts.app')
@section('content')
  <div class="page-banner-section section bg-image" data-bg="{{asset('front-assets/images/cover/1.jpg')}}">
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
        <!-- Page Banner Section End -->
        <!--Login Register section start-->
        <div class="login-register-section section pt-90 pt-lg-70 pt-md-60 pt-sm-55 pt-xs-45  pb-70 pb-lg-50 pb-md-40 pb-sm-30 pb-xs-20">
            <div class="container">
                <div class="row">

                    <div class="col-md-6 col-sm-6">
                        <div class="customer-login-register register-pt-0">
                            <div class="form-register-title">
                                <h2>Register</h2>
                                <p class="ml-4">
                                    Already registered?
                                    <a href="{{ route('login') }}" class="text-indigo-600 hover:underline">Login</a>
                                </p>
                            </div>
                            <div class="register-form">
                                <form method="POST" action="{{ route('register') }}">
                                    @csrf

                                    <!-- Name -->
                                    <div class="form-fild">
                                        <p><label for="name">Name <span class="required">*</span></label></p>
                                        <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
                                        @error('name')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Email -->
                                    <div class="form-fild mt-4">
                                        <p><label for="email">Email <span class="required">*</span></label></p>
                                        <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username">
                                        @error('email')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Password -->
                                    <div class="form-fild mt-4">
                                        <p><label for="password">Password <span class="required">*</span></label></p>
                                        <input id="password" type="password" name="password" required autocomplete="new-password">
                                        @error('password')
                                            <span class="text-red-500 text-sm">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <!-- Confirm Password -->
                                    <div class="form-fild mt-4">
                                        <p><label for="password_confirmation">Confirm Password <span class="required">*</span></label></p>
                                        <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password">
                                    </div>

                                    <!-- Terms and Privacy Policy (if enabled in Jetstream) -->
                                    @if (Laravel\Jetstream\Jetstream::hasTermsAndPrivacyPolicyFeature())
                                        <div class="form-fild mt-4">
                                            <label for="terms" class="flex items-center">
                                                <input id="terms" type="checkbox" name="terms" required>
                                                <span class="ms-2">
                                                    {!! __('I agree to the :terms_of_service and :privacy_policy', [
                                                        'terms_of_service' => '<a target="_blank" href="'.route('terms.show').'" class="underline text-sm">'.__('Terms of Service').'</a>',
                                                        'privacy_policy' => '<a target="_blank" href="'.route('policy.show').'" class="underline text-sm">'.__('Privacy Policy').'</a>',
                                                    ]) !!}
                                                </span>
                                            </label>
                                        </div>
                                    @endif

                                    <!-- Submit -->
                                    <div class="register-submit mt-4  flex items-center justify-between">
                                        <button type="submit" class="btn">Register</button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6 col-sm-6">

                    </div>
                    <!--Register Form End-->
                </div>
            </div>
        </div>
@endsection
