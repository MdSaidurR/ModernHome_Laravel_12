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
        <form action="{{ route('admin.testimonial.update', $testimonial->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{$testimonial->id}}" />
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <!-- Image Field -->
                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="main_img">Main Image <span class="tf-color-1">*</span></label>
                                <input type="file" name="main_img" id="main_img"
                                    class="form-control @error('main_img') is-invalid @enderror">
                                @error('main_img')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>

                            @if(!empty($testimonial->main_img))
                            <div>
                                <img width="150" src="{{ asset('admin-assets/uploads/testimonialImg/'.$testimonial->main_img) }}" alt="">
                            </div>
                            @endif
                        </div>

                    <!-- Reviewer Image -->
                    <div class="col-md-3">
                        <div class="mb-3">
                            <label for="reviewer_img">Reviewer Image <span class="tf-color-1">*</span></label>
                            <input type="file" name="reviewer_img" id="reviewer_img"
                                class="form-control @error('reviewer_img') is-invalid @enderror">
                            @error('reviewer_img')
                            <span class="invalid-feedback" role="alert">
                                <strong>{{ $message }}</strong>
                            </span>
                            @enderror
                        </div>

                        @if(!empty($testimonial->reviewer_img))
                        <div>
                            <img width="150" src="{{ asset('admin-assets/uploads/testimonialImg/'.$testimonial->reviewer_img) }}" alt="">
                        </div>
                        @endif
                    </div>

                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="name">Name <span class="tf-color-1">*</span></label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Reviewer Name" value="{{$testimonial->name}}">
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                         <div class="col-md-9">
                            <div class="mb-3">
                                <label for="designation">Designation <span class="tf-color-1">*</span></label>
                                <input type="text" name="designation" id="designation"
                                    class="form-control @error('designation') is-invalid @enderror"
                                    placeholder="e.g. CEO, Manager" value="{{$testimonial->designation}}">
                                @error('designation')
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
                                    <option value="publish" {{ old('status', $testimonial->status) == 'publish' ? 'selected' : '' }}>Publish</option>
                                    <option value="draft" {{ old('status', $testimonial->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                </select>
                                @error('status')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <!-- Title Field -->


                        <!-- Subtitle Field -->
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="comment">Comment <span class="tf-color-1">*</span></label>
                                <textarea name="comment" id="comment" rows="3"
                                    class="form-control @error('comment') is-invalid @enderror"
                                    placeholder="Testimonial text">{{$testimonial->comment}}</textarea>
                                @error('comment')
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
                <a href="{{ route('admin.testimonial.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>

    </div>
    <!-- /.card -->
</section>
@endsection
