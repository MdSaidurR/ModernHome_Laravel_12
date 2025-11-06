@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">CREATE NEW COUPON</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.coupon.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
</section>

<section class="content">
    <div class="container-fluid">
        <form action="{{ route('admin.coupon.update') }}" method="POST">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{ $coupon->id }}" />

            <div class="card">
                <div class="card-body">
                    <div class="row">

                        <!-- Code -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="code">Code <span class="tf-color-1">*</span></label>
                                <input type="text" name="code" id="code"
                                    class="form-control @error('code') is-invalid @enderror" placeholder="Unique Code"
                                    value="{{ old('code', $coupon->code) }}">
                                @error('code')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Type -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="type">Type <span class="tf-color-1">*</span></label>
                                <select name="type" id="type"
                                    class="form-select form-control @error('type') is-invalid @enderror">
                                    <option value="">Select</option>
                                    <option value="fixed" {{ old('type', $coupon->type) == 'fixed' ? 'selected' : '' }}>
                                        Fixed</option>
                                    <option value="percent"
                                        {{ old('type', $coupon->type) == 'percent' ? 'selected' : '' }}>Percent</option>
                                </select>
                                @error('type')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Value -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="value">Value <span class="tf-color-1">*</span></label>
                                <input type="number" step="0.01" name="value" id="value"
                                    class="form-control @error('value') is-invalid @enderror"
                                    placeholder="Discount Value" value="{{ old('value', $coupon->value) }}">
                                @error('value')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Cart Value -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="cart_value">Cart Value <span class="tf-color-1">*</span></label>
                                <input type="number" step="0.01" name="cart_value" id="cart_value"
                                    class="form-control @error('cart_value') is-invalid @enderror"
                                    placeholder="Minimum Cart Value"
                                    value="{{ old('cart_value', $coupon->cart_value) }}">
                                @error('cart_value')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Expiry Date -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="start_date">Expiry Date <span class="tf-color-1">*</span></label>
                                <input type="date" name="start_date" id="start_date"
                                    class="form-control @error('start_date') is-invalid @enderror"
                                    value="{{ old('start_date', \Carbon\Carbon::parse($coupon->start_date)->format('Y-m-d')) }}">
                                @error('start_date')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                         <div class="col-md-3">
                            <div class="mb-3">
                                <label for="expiry_date">Expiry Date <span class="tf-color-1">*</span></label>
                                <input type="date" name="expiry_date" id="expiry_date"
                                    class="form-control @error('expiry_date') is-invalid @enderror"
                                    value="{{ old('expiry_date', \Carbon\Carbon::parse($coupon->expiry_date)->format('Y-m-d')) }}">
                                @error('expiry_date')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>


                        <!-- Status -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="status">Status <span class="tf-color-1">*</span></label>
                                <select name="status" id="status"
                                    class="form-select form-control @error('status') is-invalid @enderror">
                                    <option value="">Select</option>
                                    <option value="publish"
                                        {{ old('status', $coupon->status) == 'publish' ? 'selected' : '' }}>Publish
                                    </option>
                                    <option value="draft"
                                        {{ old('status', $coupon->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                </select>
                                @error('status')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.coupon.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
</section>
@endsection
