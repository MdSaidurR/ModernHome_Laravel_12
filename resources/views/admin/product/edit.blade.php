@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">CREATE NEW PRODUCT</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.product.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <form action="{{route('admin.product.update')}}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value={{$product->id}} />

            <div class="card">
                <div class="card-body">
                    <div class="row">

                        <!-- Name Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Product Name <span class="tf-color-1">*</span></label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter Product Name" value="{{$product->name}}">
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Slug Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="slug">Slug <span class="tf-color-1">*</span></label>
                                <input type="text" name="slug" id="slug"
                                    class="form-control @error('slug') is-invalid @enderror"
                                    placeholder="Slug will be auto-generated" value="{{$product->slug}}" readonly>
                                @error('slug')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="brand_id">Category <span class="text-danger">*</span></label>
                                <select name="main_cate_id" id="main_cate_id"
                                    class="form-select form-control @error('main_cate_id') is-invalid @enderror"
                                    required>
                                    <option value="">Choose Brand</option>
                                    @foreach($mainCategory as $main)
                                    <option value="{{ $main->id }}"
                                        {{ old('main_cate_id', $product->main_cate_id) == $main->id ? 'selected' : '' }}>
                                        {{ $main->cate_name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('main_cate_id')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="sub_cate_id">Sub Category <span class="text-danger">*</span></label>
                                <select name="sub_cate_id" id="sub_cate_id"
                                    class="form-select form-control @error('sub_cate_id') is-invalid @enderror"
                                    required>
                                    <option value="">Choose Sub Category</option>
                                    @foreach($subCategory as $sub)
                                    <option value="{{ $sub->id }}"
                                        {{ old('sub_cate_id', $product->sub_cate_id) == $sub->id ? 'selected' : '' }}>
                                        {{ $sub->sub_cate_name }}
                                    </option>
                                    @endforeach
                                </select>
                                @error('sub_cate_id')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Regular Price Field -->
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="regular_price">Regular Price (RM) <span class="tf-color-1">*</span></label>
                                <input type="number" name="regular_price" id="regular_price"
                                    class="form-control @error('regular_price') is-invalid @enderror" placeholder="0.00"
                                    value="{{$product->regular_price}}">
                                @error('regular_price')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                         <div class="col-md-2">
                            <div class="mb-3">
                                <label for="discount">Discount (%) <span class="tf-color-1">*</span></label>
                                <input type="number" name="discount" id="discount"
                                    class="form-control @error('discount') is-invalid @enderror"
                                    value="{{$product->discount}}" min="0" max="100" step="0.01">
                                @error('discount')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Sale Price Field -->
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="sale_price">Sale Price (RM)</label>
                                <input type="number" name="sale_price" id="sale_price"
                                    class="form-control @error('sale_price') is-invalid @enderror" placeholder="0.00"
                                    value="{{$product->sale_price}}" readonly>
                                @error('sale_price')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- SKU Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="SKU">SKU <span class="tf-color-1">*</span></label>
                                <input type="text" name="sku" id="sku"
                                    class="form-control @error('sku') is-invalid @enderror" placeholder="Enter SKU"
                                    value="{{$product->sku}}">
                                @error('sku')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Stock Status Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="stock_status">Stock Status <span class="tf-color-1">*</span></label>
                                <select name="stock_status" id="stock_status"
                                    class="form-select form-control @error('stock_status') is-invalid @enderror"
                                    required>
                                    <option value="instock"
                                        {{ old('stock_status', strtolower($product->stock_status)) == 'instock' ? 'selected' : '' }}>
                                        In Stock
                                    </option>
                                    <option value="outofstock"
                                        {{ old('stock_status', strtolower($product->stock_status)) == 'outofstock' ? 'selected' : '' }}>
                                        Out of Stock
                                    </option>
                                </select>
                                @error('stock_status')<span class="invalid-feedback"
                                    role="alert"><strong>{{ $message }}</strong></span>@enderror
                            </div>
                        </div>

                        <!-- Status Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="status">Status <span class="tf-color-1">*</span></label>
                                <select name="status" id="status"
                                    class="form-select form-control @error('status') is-invalid @enderror">
                                    <option value="..">Select</option>
                                    <option value="publish"
                                        {{ old('status', $product->status) == 'publish' ? 'selected' : '' }}>
                                        Publish</option>
                                    <option value="draft"
                                        {{ old('status', $product->status) == 'draft' ? 'selected' : '' }}>Draft
                                    </option>
                                </select>
                                @error('status')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Quantity Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="quantity">Quantity <span class="tf-color-1">*</span></label>
                                <input type="number" name="quantity" id="quantity"
                                    class="form-control @error('quantity') is-invalid @enderror"
                                    placeholder="Enter quantity" value="{{$product->quantity}}">
                                @error('quantity')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="type"> Type <span class="tf-color-1">*</span></label>
                                <select name="type" id="type"
                                    class="form-select form-control @error('type') is-invalid @enderror">
                                    <option value="">Select Type</option>
                                    <option value="Best-Seller" {{ old('type', $product->type) == 'Best-Seller' ? 'selected' : '' }}>
                                        Best-Seller
                                    </option>
                                    <option value="New-Arrival" {{ old('type', $product->type) == 'New-Arrival' ? 'selected' : '' }}>
                                        New Arrival
                                    </option>
                                    <option value="Trending" {{ old('type', $product->type) == 'Trending' ? 'selected' : '' }}>
                                        Trending
                                    </option>
                                    <option value="Offer" {{ old('type', $product->type) == 'Offer' ? 'selected' : '' }}>
                                        Offer
                                    </option>
                                </select>

                                @error('type')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <!-- Image Field -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="image">Main Image <span class="text-danger">*</span></label>
                                <input type="file" name="image" id="image"
                                    class="form-control @error('image') is-invalid @enderror" accept="image/*">
                                @if($product->image)
                                <div class="item" id="imgpreview">
                                    <img src="{{asset('admin-assets/uploads/products')}}/{{$product->image}}" class="effect8"
                                        alt="{{$product->name}}" style="max-height: 80px;">
                                </div>
                                @endif
                                @error('image')<span class="invalid-feedback"
                                    role="alert"><strong>{{ $message }}</strong></span>@enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="image">Optional Image <span class="text-danger">*</span></label>
                                <input type="file" name="offerImg" id="offerImg"
                                    class="form-control @error('offerImg') is-invalid @enderror" accept="image/*">
                                @if($product->offerImg)
                                <div class="item" id="imgpreview">
                                    <img src="{{asset('admin-assets/uploads/products/offers')}}/{{$product->offerImg}}"
                                        class="effect8" alt="{{$product->name}}" style="max-height: 80px;">
                                </div>
                                @endif
                                @error('offerImg')<span class="invalid-feedback"
                                    role="alert"><strong>{{ $message }}</strong></span>@enderror
                            </div>

                        </div>

                        <div class="col-md-12">
                            <div class="mb-4">
                                <label for="gFile" class="form-label">Upload New Images</label>
                                <input type="file" name="images[]" id="gFile"
                                    class="form-control @error('images') is-invalid @enderror" multiple>

                                <div class="row mt-3">
                                    {{-- Previous Images --}}
                                    @if($product->images)
                                    <div class="col-md-6">
                                        <label class="form-label">Previous Images</label>
                                        <div class="d-flex flex-wrap gap-2">
                                            @foreach(explode(',', $product->images) as $img)
                                            <div class="gitems">
                                                <img src="{{ asset('admin-assets/uploads/products/thumbnails/' . trim($img)) }}"
                                                    class="effect8" alt="Previous Image"
                                                    style="max-height: 80px; border: 1px solid #ddd; padding: 4px;">
                                            </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    @endif

                                    {{-- New Image Preview --}}
                                    <div class="col-md-6">
                                        <label class="form-label">New Image Preview</label>
                                        <div id="galUpload" class="d-flex flex-wrap gap-2"></div>
                                    </div>
                                </div>

                                @error('images')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Short Description Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="short_description">Short Description</label>
                                <textarea name="short_description" id="short_description" rows="3"
                                    class="form-control @error('short_description') is-invalid @enderror"
                                    placeholder="Enter short description">{{$product->short_description}}</textarea>
                                @error('short_description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Description Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="description">Full Description <span class="tf-color-1">*</span></label>
                                <textarea name="description" id="summernote"
                                    class="summernote form-control @error('description') is-invalid @enderror"
                                    rows="10">{{$product->description}}</textarea>
                                @error('description')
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
                <button type="submit" class="btn btn-primary">Save Product</button>
                <a href="{{ route('admin.product.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>

    </div>
    <!-- /.card -->
</section>
@endsection

@section('customJs')
<script>
    $(function() {
        $("input[name='name']").on("change", function() {
            $("input[name='slug']").val(StringToSlug($(this).val()));
        });
        // Multiple Images Preview
        $("#gFile").on("change", function() {
            const gphotos = this.files;
            // Clear existing previews
            $("#galUpload").empty();
            // Loop through selected files
            $.each(gphotos, function(key, val) {
                if (val.type.startsWith('image/')) {
                    const imgUrl = URL.createObjectURL(val);
                    $("#galUpload").append(`
              <div class="item gitems">
                <img src="${imgUrl}" class="img-thumbnail" alt="Gallery Image">
              </div>
            `);
                }
            });
        });
        $("#myFile").on("change", function() {
            const [file] = this.files;
            if (file) {
                $("#imgpreview img").attr('src', URL.createObjectURL(file));
                $("#imgpreview").show();
            } else {
                $("#imgpreview").hide();
            }
        });
    });

    function StringToSlug(Text) {
        return Text
            .replace(/[^a-zA-Z0-9\u0980-\u09FF\s]+/g, "")
            .replace(/\s+/g, "-")
            .replace(/^-+/, "")
            .replace(/-+$/, "")
            .toLowerCase();
    }
</script>

<script>
    document.addEventListener("DOMContentLoaded", function () {
        let regularInput = document.getElementById("regular_price");
        let discountInput = document.getElementById("discount");
        let saleInput = document.getElementById("sale_price");

        function calculateSalePrice() {
            let regular = parseFloat(regularInput.value) || 0;
            let discount = parseFloat(discountInput.value) || 0;

            if (regular > 0 && discount >= 0) {
                let discountAmount = (regular * discount) / 100;
                let salePrice = regular - discountAmount;
                saleInput.value = salePrice.toFixed(2); // keep 2 decimal places
            } else {
                saleInput.value = "";
            }
        }

        regularInput.addEventListener("input", calculateSalePrice);
        discountInput.addEventListener("input", calculateSalePrice);
    });
</script>


@endsection
