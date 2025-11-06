<div class="row">
    <div class="col-md-6 col-12">
        <label for="name">Full Name*</label>
        <input type="text" name="name" id="name"
               class="form-control form-control-lg border-2 @error('name') is-invalid @enderror"
               placeholder="Full Name" value="{{ old('name') }}">
        @error('name') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
    </div>

    <div class="col-md-6 col-12">
        <label for="phone">Phone*</label>
        <input type="text" name="phone" id="phone"
               class="form-control form-control-lg border-2 @error('phone') is-invalid @enderror"
               placeholder="Phone" value="{{ old('phone') }}">
        @error('phone') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
    </div>

    <div class="col-12">
        <label for="address">Address*</label>
        <input type="text" name="address" id="address"
               class="form-control form-control-lg border-2 @error('address') is-invalid @enderror"
               placeholder="Street Address" value="{{ old('address') }}">
        @error('address') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
    </div>

    <div class="col-12">
        <label for="landmark">Landmark</label>
        <input type="text" name="landmark" id="landmark"
               class="form-control form-control-lg border-2 @error('landmark') is-invalid @enderror"
               placeholder="Landmark" value="{{ old('landmark') }}">
        @error('landmark') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
    </div>

    <div class="col-md-6 col-12">
        <label for="city">City*</label>
        <input type="text" name="city" id="city"
               class="form-control form-control-lg border-2 @error('city') is-invalid @enderror"
               placeholder="City" value="{{ old('city') }}">
        @error('city') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
    </div>

    <div class="col-md-6 col-12">
        <label for="state">State*</label>
        <input type="text" name="state" id="state"
               class="form-control form-control-lg border-2 @error('state') is-invalid @enderror"
               placeholder="State" value="{{ old('state') }}">
        @error('state') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
    </div>

    <div class="col-md-6 col-12 mb-20">
        <label for="zip">Zip Code*</label>
        <input type="text" name="zip" id="zip"
               class="form-control form-control-lg border-2 @error('zip') is-invalid @enderror"
               placeholder="Zip" value="{{ old('zip') }}">
        @error('zip') <span class="invalid-feedback"><strong>{{ $message }}</strong></span> @enderror
    </div>
</div>
