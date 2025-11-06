@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">CREATE NEW blog</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.blog.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <form action="{{ route('admin.blog.update', $blog->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{$blog->id}}" />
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

                            @if(!empty($blog->image))
                            <div>
                                <img width="150" src="{{ asset('/admin-assets/uploads/blogImg/'.$blog->image)}}" alt="">
                            </div>
                            @endif
                        </div>

                        <!-- Caption Field -->
                        <div class="col-md-9">
                            <div class="mb-3">
                                <label for="caption">Caption</label>
                                <input type="text" name="caption" id="caption"
                                    class="form-control @error('caption') is-invalid @enderror"
                                    placeholder="Input Caption" value="{{$blog->caption}}">
                                @error('caption')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Alt Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="alt">Alt <span class="tf-color-1">*</span></label>
                                <input type="text" name="alt" id="alt"
                                    class="form-control @error('alt') is-invalid @enderror"
                                    placeholder="Input Alt" value="{{$blog->alt}}">
                                @error('alt')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Author Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="author">Author <span class="tf-color-1">*</span></label>
                                <input type="text" name="author" id="author"
                                    class="form-control @error('author') is-invalid @enderror"
                                    placeholder="Input Author" value="{{$blog->author}}">
                                @error('author')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Category Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="category">Category <span class="tf-color-1">*</span></label>
                                <select name="category" id="category"
                                    class="form-select form-control @error('category') is-invalid @enderror">
                                    <option value="">Select</option>
                                    <option value="Blog" @if(old('category', $blog->category)=='Blog') selected @endif>Blog</option>
                                    <option value="About" @if(old('category', $blog->category)=='About') selected @endif>About</option>

                                </select>
                                @error('category')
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
                                    <option value="publish" {{ old('status', $blog->status) == 'publish' ? 'selected' : '' }}>Publish</option>
                                    <option value="draft" {{ old('status', $blog->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                </select>
                                @error('status')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Title Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="title">Title <span class="tf-color-1">*</span></label>
                                <input type="text" name="title" id="title"
                                    class="form-control @error('title') is-invalid @enderror" placeholder="Input Title"
                                    value="{{$blog->title}}">
                                @error('title')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Subtitle Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="subtitle">Subtitle</label>
                                <textarea name="subtitle" id="subtitle" rows="3"
                                    class="form-control @error('subtitle') is-invalid @enderror"
                                    placeholder="Input Subtitle">{{$blog->subtitle}}</textarea>
                                @error('subtitle')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Slug Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="slug">Slug <span class="tf-color-1">*</span></label>
                                <input type="text" name="slug" id="slug"
                                    class="form-control @error('slug') is-invalid @enderror" placeholder="Slug"
                                    value="{{$blog->slug}}">
                                @error('slug')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Content Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="description">Description <span class="tf-color-1">*</span></label>
                                <textarea name="description" id="summernote"
                                    class="summernote form-control @error('description') is-invalid @enderror"
                                    rows="20">{{$blog->description}}</textarea>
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
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.blog.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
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
