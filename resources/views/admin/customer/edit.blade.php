@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h6 class="listTitle">UPDATE CUSTOMER RECORD</h6>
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
        <form action="{{ route('admin.customer.update', $customer->id) }}" method="post" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{ $customer->id }}" />
            <div class="card">
                <div class="card-body">
                    <div class="row">

                        <div class="col-md-4">
                            <div class="mb-3">
                                <label for="name">Name</label>
                                <input type="text" name="name" id="name"
                                    class="form-control @error('name') is-invalid @enderror"
                                    placeholder="Enter Name" value="{{ old('name', $customer->name) }}">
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
                                    placeholder="Enter Email" value="{{ old('email', $customer->email) }}">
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
                                    placeholder="Enter Phone Number" value="{{ old('phone', $customer->phone) }}">
                                @error('phone')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                                @enderror
                            </div>
                        </div>

                        <div class="col-md-2">
                            <div class="mb-3">
                                <label for="category">Category <span class="tf-color-1">*</span></label>
                                <select name="category" id="category"
                                    class="form-select form-control @error('category') is-invalid @enderror" required>
                                    <option value="">Select Category</option>

                                    <option value="Shah_alam" {{ old('category', $customer->category ?? '') == 'Shah_alam' ? 'selected' : '' }}>Shah Alam</option>
                                    <option value="Puncak_alam" {{ old('category', $customer->category ?? '') == 'Puncak_alam' ? 'selected' : '' }}>Puncak Alam</option>
                                    <option value="Prabot_serdang" {{ old('category', $customer->category ?? '') == 'Prabot_serdang' ? 'selected' : '' }}>Plaza Prabot Serdang</option>
                                    <option value="Puchong_gateway" {{ old('category', $customer->category ?? '') == 'Puchong_gateway' ? 'selected' : '' }}>Puchong Gateway</option>
                                    <option value="Seri_kembangan" {{ old('category', $customer->category ?? '') == 'Seri_kembangan' ? 'selected' : '' }}>Seri Kembangan</option>
                                    <option value="Avenue_puchong" {{ old('category', $customer->category ?? '') == 'Avenue_puchong' ? 'selected' : '' }}>Avenue Puchong</option>
                                    <option value="Nilai" {{ old('category', $customer->category ?? '') == 'Nilai' ? 'selected' : '' }}>Nilai</option>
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
                <button type="submit" class="btn btn-primary">Update</button>
                <a href="{{ route('admin.customer.list') }}" class="btn btn-outline-dark ml-3">Cancel</a>
            </div>
        </form>

    </div>
    <!-- /.card -->
</section>
@endsection

