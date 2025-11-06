@extends('admin.layouts.app')

@section('content')
<section class="content-header">
    <div class="container-fluid my-2">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h3 class="listTitle">CREATE NEW IMAGE SLIDER</h3>
            </div>
            <div class="col-sm-6 text-right">
                <a href="{{ route('admin.users.list') }}" class="btn btn-primary">Back</a>
            </div>
        </div>
    </div>
    <!-- /.container-fluid -->
</section>
<!-- Main content -->
<section class="content">
    <!-- Default box -->
    <div class="container-fluid">
      <form method="POST" action="{{ route('admin.users.store') }}">
            @csrf
        <div class="card">
            <div class="card-body">
            <div class="row">
                <!-- Name -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="name" class="form-label">Name <span class="tf-color-1">*</span></label>
                        <input type="text" name="name" id="name"
                            class="form-control @error('name') is-invalid @enderror"
                            placeholder="Enter Name" value="{{ old('name') }}" required autofocus autocomplete="name">
                        @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- Email -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="email" class="form-label">Email <span class="tf-color-1">*</span></label>
                        <input type="email" name="email" id="email"
                            class="form-control @error('email') is-invalid @enderror"
                            placeholder="Enter Email" value="{{ old('email') }}" required autocomplete="username">
                        @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- Password -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="password" class="form-label">Password <span class="tf-color-1">*</span></label>
                        <input type="password" name="password" id="password"
                            class="form-control @error('password') is-invalid @enderror"
                            placeholder="Enter Password" required autocomplete="new-password">
                        @error('password')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- Confirm Password -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label">Confirm Password <span class="tf-color-1">*</span></label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                            class="form-control" placeholder="Confirm Password" required autocomplete="new-password">
                    </div>
                </div>

                <!-- User Type -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="utype" class="form-label">User Type <span class="tf-color-1">*</span></label>
                        <select id="utype" name="utype"
                                class="form-select @error('utype') is-invalid @enderror" required>
                            <option value="">-- Select User Type --</option>
                            <option value="Admin" {{ old('utype') == 'Admin' ? 'selected' : '' }}>Admin</option>
                            <option value="User" {{ old('utype') == 'User' ? 'selected' : '' }}>User</option>
                        </select>
                        @error('utype')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- Status -->
                <div class="col-md-6">
                    <div class="mb-3">
                        <label for="status" class="form-label">Status <span class="tf-color-1">*</span></label>
                        <select id="status" name="status"
                                class="form-select @error('status') is-invalid @enderror" required>
                            <option value="">-- Select Status --</option>
                            <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Active</option>
                            <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Inactive</option>
                        </select>
                        @error('status')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                        @enderror
                    </div>
                </div>

                <!-- Submit -->
                <div class="col-md-12">
                    <div class="mb-3 text-end">
                        <button type="submit" class="btn btn-primary">Register</button>
                    </div>
                </div>
            </div>
            </div>
        </div>
        </form>
    </div>
    <!-- /.card -->
</section>
@endsection
