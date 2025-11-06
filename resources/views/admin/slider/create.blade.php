@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">CREATE NEW IMAGE SLIDER</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.slider.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <form action="{{route('admin.slider.store')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!-- Image Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="image">Image <span class="tf-color-1">*</span></label>
                                <input type="file" name="image" id="image"
                                    class="form-control @error('image') is-invalid @enderror">
                                @error('image')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="alt">Alt</label>
                                <input type="text" name="alt" id="alt"
                                    class="form-control @error('link') is-invalid @enderror"
                                    placeholder="Input Alt" value="{{ old('alt') }}">
                                @error('alt')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                         <!-- Author Field -->
                         <div class="col-md-2">
                            <div class="mb-3">
                                <label for="category">Category <span class="tf-color-1">*</span></label>
                                <select name="category" id="category"
                                        class="form-select @error('category') is-invalid @enderror" required>
                                    <option value="">Select</option>
                                    <option value="slider" {{ old('category') == 'slider' ? 'selected' : '' }}>Slider</option>
                                    <option value="coverImg" {{ old('category') == 'coverImg' ? 'selected' : '' }}>Cover Image</option>
                                </select>
                                @error('category')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="position">Position <span class="tf-color-1">*</span></label>
                                <select name="position" id="position"
                                        class="form-select @error('position') is-invalid @enderror" required>
                                    <option value="">Select Position</option>

                                    <option value="home" {{ old('position') == 'home' ? 'selected' : '' }}>Home Page</option>
                                    <option value="shop" {{ old('position') == 'shop' ? 'selected' : '' }}>Shop Page</option>
                                    <option value="blog" {{ old('position') == 'blog' ? 'selected' : '' }}>Blog Page</option>
                                    <option value="product" {{ old('position') == 'product' ? 'selected' : '' }}>Product Page</option>
                                    <option value="tracking" {{ old('position') == 'tracking' ? 'selected' : '' }}>Tracking Page</option>
                                    <option value="shipping" {{ old('position') == 'shipping' ? 'selected' : '' }}>Shipping Page</option>
                                    <option value="about" {{ old('position') == 'about' ? 'selected' : '' }}>About Page</option>
                                    <option value="contact" {{ old('position') == 'contact' ? 'selected' : '' }}>Contact Page</option>
                                    <option value="refund" {{ old('position') == 'refund' ? 'selected' : '' }}>Refund Page</option>
                                    <option value="tax" {{ old('position') == 'tax' ? 'selected' : '' }}>Tax Page</option>
                                    <option value="product_details" {{ old('position') == 'product_details' ? 'selected' : '' }}>Product Details Page</option>
                                    <option value="blog_details" {{ old('position') == 'blog_details' ? 'selected' : '' }}>Blog Details Page</option>
                                    <option value="login" {{ old('position') == 'login' ? 'selected' : '' }}>Login Page</option>
                                    <option value="register" {{ old('position') == 'register' ? 'selected' : '' }}>Register Page</option>
                                    <option value="cart" {{ old('position') == 'cart' ? 'selected' : '' }}>Cart Page</option>
                                    <option value="checkout" {{ old('position') == 'checkout' ? 'selected' : '' }}>Checkout Page</option>
                                </select>

                                @error('position')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>


                        <!-- Status Field -->
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="status">Status <span class="tf-color-1">*</span></label>
                                <select name="status" id="status"
                                    class="form-select @error('status') is-invalid @enderror">
                                    <option value="..">Select</option>
                                    <option value="publish" {{ old('status') == 'publish' ? 'selected' : '' }}>Publish</option>
                                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                </select>
                                @error('status')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="caption">Caption</label>
                                <input type="text" name="caption" id="caption"
                                    class="form-control @error('caption') is-invalid @enderror"
                                    placeholder="Input Caption" value="{{ old('caption') }}">
                                @error('caption')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pb-5 pt-3">
                <button type="submit" class="btn btn-primary">Create</button>
                <a href="{{ route('admin.slider.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
    <!-- /.card -->
</section>
@endsection

@section('customJs')
<script>
$(function() {
    $("input[name='title']").on("change", function() {
        $("input[name='slug']").val(StringToSlug($(this).val()));
    });
});

function StringToSlug(Text) {
    return Text
        // Remove punctuation marks and special characters except letters, digits, and spaces
        .replace(/[^a-zA-Z0-9\u0980-\u09FF\s]+/g, "")
        // Replace spaces between words with a hyphen
        .replace(/\s+/g, "-")
        // Remove leading hyphens if any
        .replace(/^-+/, "")
        // Remove trailing hyphens if any
        .replace(/-+$/, "")
        // Convert to lowercase (doesn't affect Bangla but handles English)
        .toLowerCase();
}
</script>
@endsection
