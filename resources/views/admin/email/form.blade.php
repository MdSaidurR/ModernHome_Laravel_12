@extends('admin.layouts.app')

@section('content')

<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-md-12">
            <div class="card p-2 ">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class=" mb-0">EMAIL FORM</h5>
                    <a href="{{route('admin.email.list')}}" class="btn btn-primary">
                        Back
                    </a>
                </div>
            </div>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>

<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <form action="{{route('admin.customer.email')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">

                      <div class="col-md-2">
                            <div class="mb-3">
                                <label for="category">Category <span class="tf-color-1">*</span></label>
                                <select name="category" id="category"
                                    class="form-select form-control @error('category') is-invalid @enderror">

                                    <option value="">Select Category</option>
                                    <option value="all" {{ old('category') == 'all' ? 'selected' : '' }}>All Category</option>
                                    <option value="Shah_alam" {{ old('category') == 'Shah_alam' ? 'selected' : '' }}>Shah Alam</option>
                                    <option value="Puncak_alam" {{ old('category') == 'Puncak_alam' ? 'selected' : '' }}> Puncak Alam</option>
                                    <option value="Prabot_serdang" {{ old('category') == 'Prabot_serdang' ? 'selected' : '' }}>Plaza Prabot Serdang</option>
                                    <option value="Puchong_gateway" {{ old('category') == 'Puchong_gateway' ? 'selected' : '' }}>Puchong Gateway</option>
                                    <option value="Seri_kembangan" {{ old('category') == 'Seri_kembangan' ? 'selected' : '' }}>Seri Kembangan</option>
                                    <option value="Avenue_puchong" {{ old('category') == 'Avenue_puchong' ? 'selected' : '' }}>Avenue Puchong</option>
                                    <option value="Nilai" {{ old('category') == 'Nilai' ? 'selected' : '' }}>Nilai</option>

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
                                <label for="attachment">Attachment</label>
                                <input type="file" name="attachment" id="attachment"
                                    class="form-control @error('attachment') is-invalid @enderror">
                                @error('attachment')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                       <div class="col-md-12">
                            <div class="mb-3">
                                <label for="subject">Subject</label>
                                <input type="text" name="subject" id="subject"
                                    class="form-control @error('subject') is-invalid @enderror"
                                    placeholder="Enter Subject" value="{{ old('subject') }}">
                                @error('subject')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                         <div class="col-md-12">
                            <div class="mb-3">
                                <label for="email_body">Email Body <span class="tf-color-1">*</span></label>
                                <textarea name="email_body" id="summernote"
                                    class="summernote form-control @error('email_body') is-invalid @enderror"
                                    rows="20">{{ old('email_body') }}</textarea>

                                @error('email_body')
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
                <a href="{{ route('admin.customer.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>
    </div>
    <!-- /.card -->
</section>
@endsection

