@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h6 class="listTitle">UPDATE REVIEW</h6>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.review.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <form action="{{ route('admin.review.update', $review->id) }}" method="post">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{ $review->id }}" />

            <div class="card">
                <div class="card-body">
                    <div class="row">

                        <!-- Name -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter Name" value="{{ old('name', $review->name) }}">
                                @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Email -->
                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Enter Email" value="{{ old('email', $review->email) }}">
                                @error('email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Rating -->
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="rating">Rating</label>
                                <select name="rating" id="rating"
                                    class="form-select form-control @error('rating') is-invalid @enderror">
                                    <option value="">Select Rating</option>
                                    @for ($i = 1; $i <= 5; $i++)
                                        <option value="{{ $i }}" {{ old('rating', $review->rating) == $i ? 'selected' : '' }}>
                                            {{ $i }}{{ $i > 1 ? '' : '' }}
                                        </option>
                                    @endfor
                                </select>
                                @error('rating')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="status">Status</label>
                                <select name="status" id="status"
                                    class="form-select form-control @error('status') is-invalid @enderror">
                                    <option value="draft" {{ old('status', $review->status) == 'draft' ? 'selected' : '' }}>Draft</option>
                                    <option value="publish" {{ old('status', $review->status) == 'publish' ? 'selected' : '' }}>Publish</option>
                                </select>
                                @error('status')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                    </div>

                    <!-- Review Text -->
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="review">Review</label>
                                <textarea name="review" id="review"
                                    class="form-control @error('review') is-invalid @enderror"
                                    rows="4" placeholder="Write review here...">{{ old('review', $review->review) }}</textarea>
                                @error('review')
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
                <a href="{{ route('admin.review.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
    <!-- /.card -->
</section>
@endsection

