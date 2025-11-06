@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">CREATE NEW IMAGE SLIDER</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.main-category.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <form action="{{ route('admin.main-category.update', $mainCategory->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{$mainCategory->id}}" />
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

                            @if(!empty($mainCategory->image))
                            <div>
                                <img width="150" src="{{ asset('/admin-assets/uploads/mainCateImg/'.$mainCategory->image)}}" alt="">
                            </div>
                            @endif
                        </div>

                         <!-- Author Field -->
                         <div class="col-md-3">
                            <div class="mb-3">
                                <label for="cate_name">Category Name <span class="tf-color-1">*</span></label>
                                <input type="text" name="cate_name" id="cate_name"
                                    class="form-control @error('cate_name') is-invalid @enderror"
                                    placeholder="Input cate name" value="{{ $mainCategory->cate_name }}">
                                @error('cate_name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                         <div class="col-md-3">
                            <div class="mb-3">
                                <label for="slug">Slug <span class="tf-color-1">*</span></label>
                                <input type="text" name="maincateslug" id="maincateslug"
                                    class="form-control @error('maincateslug') is-invalid @enderror" placeholder="maincateslug"
                                    value="{{$mainCategory->maincateslug}}" readonly>
                                @error('maincateslug')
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
                                    <option value="publish" {{ old('status', $mainCategory->status) == 'publish' ? 'selected' : '' }}>Publish</option>
                                    <option value="draft" {{ old('status', $mainCategory->status) == 'draft' ? 'selected' : '' }}>Draft</option>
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
                <a href="{{ route('admin.main-category.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
    <!-- /.card -->
</section>
@endsection

@section('customJs')
<script>
$(function() {
    $("input[name='cate_name']").on("change", function() {
        $("input[name='maincateslug']").val(StringToSlug($(this).val()));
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
