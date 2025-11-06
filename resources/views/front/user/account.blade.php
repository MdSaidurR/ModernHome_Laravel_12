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
                    <!-- My Account Tab Menu End -->

                    <!-- My Account Tab Content Start -->
                    <div class="col-lg-9 col-12">
                        <div class="myaccount-content">

                                    <div class="rounded-0">
                                        <h4 class="mb-0 text-white fw-bold p-2" style="background-color:#f56e00;">Account Details</h4>
                                    </div>

                                    @if (session('status'))
                                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                                                {{ session('status') }}
                                           <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                        </div>
                                    @endif

                                    <div class="account-details-form p-2">
                                       <form action="{{ route('user.user.update', $user->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="id" value="{{ $user->id }}" />
                                            <div class="row">
                                                <!-- Name -->
                                                <div class="col-12 mb-3">
                                                    <label for="name" class="form-label">Name <span class="tf-color-1">*</span></label>
                                                    <input type="text" name="name" id="name"
                                                        class="form-control @error('name') is-invalid @enderror"
                                                        placeholder="Enter Name" value="{{ old('name', $user->name) }}" required autofocus autocomplete="name">
                                                    @error('name')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <!-- Email -->
                                                <div class="col-12 mb-3">
                                                    <label for="email" class="form-label">Email <span class="tf-color-1">*</span></label>
                                                    <input type="email" name="email" id="email"
                                                        class="form-control @error('email') is-invalid @enderror"
                                                        placeholder="Enter Email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                                                    @error('email')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <!-- Current Password -->
                                                <div class="col-12 mb-3">
                                                    <label for="current_pwd" class="form-label">Current Password</label>
                                                    <input type="password" name="current_pwd" id="current_pwd"
                                                        class="form-control @error('current_pwd') is-invalid @enderror"
                                                        placeholder="Enter Current Password">
                                                    @error('current_pwd')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <!-- New Password -->
                                                <div class="col-lg-6 col-12 mb-3">
                                                    <label for="new_pwd" class="form-label">New Password</label>
                                                    <input type="password" name="new_pwd" id="new_pwd"
                                                        class="form-control @error('new_pwd') is-invalid @enderror"
                                                        placeholder="Enter New Password">
                                                    @error('new_pwd')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <!-- Confirm New Password -->
                                                <div class="col-lg-6 col-12 mb-3">
                                                    <label for="new_pwd_confirmation" class="form-label">Confirm Password</label>
                                                    <input type="password" name="new_pwd_confirmation" id="new_pwd_confirmation"
                                                        class="form-control @error('new_pwd_confirmation') is-invalid @enderror"
                                                        placeholder="Confirm New Password">
                                                    @error('new_pwd_confirmation')
                                                        <span class="invalid-feedback" role="alert">
                                                            <strong>{{ $message }}</strong>
                                                        </span>
                                                    @enderror
                                                </div>

                                                <!-- Submit -->
                                                <div class="col-12">
                                                    <button type="submit" class="btn btn-primary">Save Changes</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                    </div>
                    <!-- My Account Tab Content End -->
                </div>

            </div>

        </div>
    </div>
</div>
@endsection
