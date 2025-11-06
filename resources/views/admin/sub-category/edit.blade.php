@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">CREATE NEW SUB CATEGORY</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.sub-category.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <form action="{{ route('admin.sub-category.update', $subCategory->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{$subCategory->id}}" />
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

                            @if(!empty($subCategory->image))
                            <div>
                                <img width="150" src="{{ asset('/admin-assets/uploads/subCateImg/'.$subCategory->image)}}" alt="">
                            </div>
                            @endif
                        </div>

                         <!-- Author Field -->
                         <div class="col-md-3">
                            <div class="mb-3">
                                <label for="cate_name">Sub Category Name <span class="tf-color-1">*</span></label>
                                <input type="text" name="sub_cate_name" id="sub_cate_name"
                                    class="form-control @error('sub_cate_name') is-invalid @enderror"
                                    placeholder="Input Sub cate name" value="{{ $subCategory->sub_cate_name }}">
                                @error('sub_cate_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="alt">Slug</label>
                                <input type="text" name="subcateslug" id="subcateslug"
                                    class="form-control @error('subcateslug') is-invalid @enderror"
                                    placeholder="Input " value="{{ $subCategory->subcateslug }}" readonly>
                                @error('subcateslug')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Status Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="status">Status <span class="tf-color-1">*</span></label>
                                <select name="status" id="status"
                                    class="form-select form-control @error('status') is-invalid @enderror">
                                    <option value="..">Select</option>
                                    <option value="publish" {{ old('status', $subCategory->status) == 'publish' ? 'selected' : '' }}>Publish</option>
                                    <option value="draft" {{ old('status', $subCategory->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                </select>
                                @error('status')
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
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.sub-category.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
    <!-- /.card -->
</section>
@endsection

@section('customJs')
<script>
$(function() {
    $("input[name='sub_cate_name']").on("change", function() {
        $("input[name='subcateslug']").val(StringToSlug($(this).val()));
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
@endsection
