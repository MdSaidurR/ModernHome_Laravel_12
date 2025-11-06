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
        <form action="{{ route('admin.product.store') }}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">

                        <!-- Name Field -->
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Product Name <span class="tf-color-1">*</span></label>
                                <input type="text" name="name" id="name"
                                       class="form-control @error('name') is-invalid @enderror"
                                       placeholder="Enter Product Name"
                                       value="{{ old('name') }}">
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
                                    placeholder="Slug will be auto-generated"
                                    value="{{ old('slug') }}" readonly>
                                @error('slug')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="main_cate_id">Category <span class="tf-color-1">*</span></label>
                                <select name="main_cate_id" id="main_cate_id"
                                        class="form-select @error('main_cate_id') is-invalid @enderror">
                                    <option value="">Choose Category</option>
                                    @foreach($mainCategory as $mainCate)
                                        <option value="{{ $mainCate->id }}" {{ old('main_cate_id') == $mainCate->id ? 'selected' : '' }}>
                                            {{ $mainCate->cate_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('main_cate_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="sub_cate_id">Sub Category <span class="tf-color-1">*</span></label>
                                <select name="sub_cate_id" id="sub_cate_id"
                                        class="form-select @error('sub_cate_id') is-invalid @enderror">
                                    <option value="">Choose Sub Category</option>
                                    @foreach($subCategory as $subCate)
                                        <option value="{{ $subCate->id }}" {{ old('sub_cate_id') == $subCate->id ? 'selected' : '' }}>
                                            {{ $subCate->sub_cate_name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('sub_cate_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>



                        <!-- Regular Price Field -->
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="regular_price">Regular Price (RM) <span class="tf-color-1">*</span></label>
                                <input type="number" name="regular_price" id="regular_price"
                                    class="form-control @error('regular_price') is-invalid @enderror"
                                    value="{{ old('regular_price') }}" step="0.01">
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
                                    value="{{ old('discount') }}" min="0" max="100" step="0.01">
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
                                    class="form-control @error('sale_price') is-invalid @enderror"
                                    value="{{ old('sale_price') }}" step="0.01" readonly>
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
                                       class="form-control @error('sku') is-invalid @enderror"
                                       placeholder="Enter SKU" value="{{ old('sku') }}">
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
                                        class="form-select @error('stock_status') is-invalid @enderror">
                                    <option value="">Select</option>
                                    <option value="instock" {{ old('stock_status') == 'instock' ? 'selected' : '' }}>In Stock</option>
                                    <option value="outofstock" {{ old('stock_status') == 'outofstock' ? 'selected' : '' }}>Out of Stock</option>
                                </select>
                                @error('stock_status')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Status Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="status">Publish Status <span class="tf-color-1">*</span></label>
                                <select name="status" id="status"
                                        class="form-select @error('status') is-invalid @enderror">
                                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="publish" {{ old('status') == 'publish' ? 'selected' : '' }}>Published</option>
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
                                       placeholder="Enter quantity" value="{{ old('quantity', 10) }}">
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
                                    <option value="..">Select</option>
                                   <option value="Best-Seller" {{ old('type') == 'Best-Seller' ? 'selected' : '' }}>Best Seller
                                    </option>
                                    <option value="New-Arrival" {{ old('type') == 'New-Arrival' ? 'selected' : '' }}>New Arrival
                                    </option>
                                    <option value="Trending" {{ old('type') == 'Trending' ? 'selected' : '' }}>Trending
                                    </option>
                                    <option value="Offer" {{ old('type') == 'Offer' ? 'selected' : '' }}>Offer
                                    </option>

                                </select>

                                @error('status')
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
                                @error('image')<span class="invalid-feedback"
                                    role="alert"><strong>{{ $message }}</strong></span>@enderror
                            </div>
                        </div>

                        <div class="col-md-4">
                        <div class="mb-3">
                                <label for="image">Optional Image <span class="text-danger">*</span></label>
                                <input type="file" name="offerImg" id="offerImg"
                                    class="form-control @error('offerImg') is-invalid @enderror" accept="image/*">
                                @error('offerImg')<span class="invalid-feedback"
                                    role="alert"><strong>{{ $message }}</strong></span>@enderror
                            </div>

                        </div>

                         <div class="col-md-12">
                             <div class="mb-3">
                            <label for="gFile" class="form-label">Upload Multiple Images</label>
                            <input type="file" name="images[]" id="gFile"
                                    class="form-control @error('images') is-invalid @enderror" multiple>
                            <div id="galUpload" class="d-flex flex-wrap mt-3"></div>
                             @error('images')<span class="invalid-feedback"
                                    role="alert"><strong>{{ $message }}</strong></span>@enderror
                            </div>
                        </div>


                        <!-- Short Description Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="short_description">Short Description</label>
                                <textarea name="short_description" id="short_description" rows="3"
                                          class="form-control @error('short_description') is-invalid @enderror"
                                          placeholder="Enter short description">{{ old('short_description') }}</textarea>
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
                                          rows="10">{{ old('description') }}</textarea>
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
      $("#gFile").on("change", function () {
        const gphotos = this.files;

        // Clear existing previews
        $("#galUpload").empty();

        // Loop through selected files
        $.each(gphotos, function (key, val) {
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

       $("#myFile").on("change", function () {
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
