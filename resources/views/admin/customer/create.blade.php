@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h6 class="listTitle">CREATE NEW CUSTOMER</h6>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.customer.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
        <form action="{{route('admin.customer.store')}}" method="post" enctype="multipart/form-data">
            @csrf
            <div class="card">
                <div class="card-body">
                    <div class="row">
                       <div class="col-md-4">
                            <div class="mb-3">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter Name" value="{{ old('name') }}">
                                @error('name')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="email">Email</label>
                                <input type="email" name="email" id="email"
                                    class="form-control @error('email') is-invalid @enderror"
                                    placeholder="Enter Email" value="{{ old('email') }}">
                                @error('email')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="mb-3">
                                <label for="phone">Phone</label>
                                <input type="text" name="phone" id="phone"
                                    class="form-control @error('phone') is-invalid @enderror"
                                    placeholder="Enter Phone Number" value="{{ old('phone') }}">
                                @error('phone')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>
                        <!-- Status Field -->
                       <div class="col-md-2">
                        <div class="mb-3">
                            <label for="category">Category <span class="tf-color-1">*</span></label>
                            <select name="category" id="category"
                                class="form-select form-control @error('category') is-invalid @enderror">
                                <option value="">Select Category</option>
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

