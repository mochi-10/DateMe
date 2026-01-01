@extends('layouts.backend')

@section('content')
          <div class="row mt-4">
            <div class="col-md-12">
              <div class="card">
                <div class="card-body">
                  <h4 class="card-title">Admin Create New User</h4>

    <div class="content-wrapper">
    <div class="row">
        <div class="col-md-8 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <h4 class="card-title">User Information</h4>
                    <p class="card-description">Fill in the details to create a new user</p>

                    <form action="{{ route('users.store') }}" method="POST" enctype="multipart/form-data" class="forms-sample">
                        @csrf

                        <div class="row">
                            <div class="col-md-3 text-center mb-4">
                                <div class="mb-3">
                                    <img id="profileImagePreview" src="{{ asset('public/images/faces/face1.jpg') }}"
                                         alt="Profile Image" class="profile-image-upload mb-2">
                                </div>
                                <div class="file-upload">
                                    <label class="file-upload-btn btn btn-gradient-primary btn-sm">
                                        Choose Photo
                                        <input type="file" class="file-upload-input" name="profile_photo"
                                               onchange="readURL(this);">
                                    </label>
                                </div>
                            </div>

                            <div class="col-md-9">
                                <div class="form-group">
                                    <label for="name">Full Name <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control form-control-sm @error('name') is-invalid @enderror"
                                           id="name" name="name" value="{{ old('name') }}" required
                                           placeholder="Enter full name">
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="email">Email <span class="text-danger">*</span></label>
                                            <input type="email" class="form-control form-control-sm @error('email') is-invalid @enderror"
                                                   id="email" name="email" value="{{ old('email') }}" required>
                                            @error('email')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="phone">Phone</label>
                                            <input type="text" class="form-control form-control-sm @error('phone') is-invalid @enderror"
                                                   id="phone" name="phone" value="{{ old('phone') }}"
                                                   placeholder="Enter phone number">
                                            @error('phone')
                                                <span class="invalid-feedback" role="alert">
                                                    <strong>{{ $message }}</strong>
                                                </span>
                                            @enderror
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password">Password <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="password" class="form-control form-control-sm @error('password') is-invalid @enderror"
                                                       id="password" name="password" required>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary toggle-password" type="button">
                                                        <i class="typcn typcn-eye"></i>
                                                    </button>
                                                </div>
                                                @error('password')
                                                    <span class="invalid-feedback" role="alert">
                                                        <strong>{{ $message }}</strong>
                                                    </span>
                                                @enderror
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="form-group">
                                            <label for="password_confirmation">Confirm Password <span class="text-danger">*</span></label>
                                            <div class="input-group">
                                                <input type="password" class="form-control form-control-sm"
                                                       id="password_confirmation" name="password_confirmation" required>
                                                <div class="input-group-append">
                                                    <button class="btn btn-outline-secondary toggle-password" type="button">
                                                        <i class="typcn typcn-eye"></i>
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="gender">Gender</label>
                                    <select class="form-control form-control-sm @error('gender') is-invalid @enderror"
                                            id="gender" name="gender">
                                        <option value="">Select Gender</option>
                                        <option value="male" {{ old('gender') == 'male' ? 'selected' : '' }}>Male</option>
                                        <option value="female" {{ old('gender') == 'female' ? 'selected' : '' }}>Female</option>
                                        <option value="other" {{ old('gender') == 'other' ? 'selected' : '' }}>Other</option>
                                    </select>
                                    @error('gender')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="date_of_birth">Date of Birth</label>
                                    <input type="date" class="form-control form-control-sm @error('date_of_birth') is-invalid @enderror"
                                           id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}">
                                    @error('date_of_birth')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="status">Status</label>
                                    <select class="form-control form-control-sm @error('status') is-invalid @enderror"
                                            id="status" name="status">
                                        <option value="single" {{ old('status') == 'single' ? 'selected' : '' }}>Single</option>
                                        <option value="married" {{ old('status') == 'married' ? 'selected' : '' }}>Married</option>
                                        <!-- <option value="divorced" {{ old('status') == 'divorced' ? 'selected' : '' }}>Divorced</option>
                                        <option value="widowed" {{ old('status') == 'widowed' ? 'selected' : '' }}>Widowed</option> -->
                                    </select>
                                    @error('status')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                            <tr>
                                <th class="p-1" style="font-size: 0.85rem">City</th>
                                <td class="p-1">
                                    <input type="text" class="form-control form-control-sm @error('city') is-invalid @enderror"
                                           id="city" name="city" value="{{ old('city') }}">
                                    @error('city')
                                        <span class="invalid-feedback" role="alert">
                                            <small style="font-size: 0.75rem">{{ $message }}</small>
                                        </span>
                                    @enderror
                                </td>
                            </tr>

                            <tr>
                                <th class="p-1" style="font-size: 0.85rem">Country</th>
                                <td class="p-1">
                                    <input type="text" class="form-control form-control-sm @error('country') is-invalid @enderror"
                                           id="country" name="country" value="{{ old('country') }}">
                                    @error('country')
                                        <span class="invalid-feedback" role="alert">
                                            <small style="font-size: 0.75rem">{{ $message }}</small>
                                        </span>
                                    @enderror
                                </td>
                            </tr>

                            <tr>
                                <th class="p-1" style="font-size: 0.85rem">Profile Photo</th>
                                <td class="p-1">
                                    <div class="custom-file">
                                        <input type="file" class="custom-file-input custom-file-input-sm @error('profile_photo') is-invalid @enderror"
                                               id="profile_photo" name="profile_photo">
                                        <label class="custom-file-label" for="profile_photo" style="font-size: 0.8rem">Choose file</label>
                                        @error('profile_photo')
                                            <span class="invalid-feedback" role="alert">
                                                <small style="font-size: 0.75rem">{{ $message }}</small>
                                            </span>
                                        @enderror
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <th class="p-1" style="font-size: 0.85rem">Admin</th>
                                <td class="p-1">
                                    <div class="form-check">
                                        <input type="checkbox" class="form-check-input" id="is_admin" name="is_admin" value="1"
                                               {{ old('is_admin') ? 'checked' : '' }}>
                                        <label class="form-check-label" for="is_admin" style="font-size: 0.8rem">Grant admin privileges</label>
                                    </div>
                                </td>
                            </tr>

                            <tr>
                                <td colspan="2" class="text-right p-1">
                                    <button type="submit" class="btn btn-primary btn-sm py-1 px-2">
                                        <i class="typcn typcn-plus" style="font-size: 0.8rem"></i> <span style="font-size: 0.8rem">Create User</span>
                                    </button>
            </div>

        </div>
    </div>
</div>

<style>
    .profile-image-upload {
        width: 120px;
        height: 120px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #e9ecef;
    }
    .file-upload {
        position: relative;
        overflow: hidden;
        display: inline-block;
    }
    .file-upload-btn {
        border: 1px solid #4B49AC;
        color: #4B49AC;
        background-color: #fff;
        padding: 6px 12px;
        border-radius: 4px;
        font-size: 14px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    .file-upload-btn:hover {
        background-color: #f8f9fa;
    }
    .file-upload-input {
        position: absolute;
        left: 0;
        top: 0;
        opacity: 0;
        width: 100%;
        height: 100%;
        cursor: pointer;
    }
</style>

<!-- Custom scripts for this page -->
<script>
    // Show image preview when a new image is selected
    function readURL(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                $('#profileImagePreview').attr('src', e.target.result);
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Initialize tooltips
    $(function () {
        $('[data-toggle="tooltip"]').tooltip();
    });
</script>

@if(session('success'))
<script>
    $(document).ready(function(){
        showNotification('top', 'right', 'success', 'Success!', '{{ session('success') }}');
    });
</script>
@endif

@if($errors->any())
<script>
    $(document).ready(function(){
        @foreach($errors->all() as $error)
            showNotification('top', 'right', 'danger', 'Error!', '{{ $error }}');
        @endforeach
    });
</script>
@endif

<style>
    .toggle-password {
        cursor: pointer;
    }
    .custom-file-label::after {
        content: "Browse";
    }
</style>



<script>
    // Toggle password visibility
    $(document).on('click', '.toggle-password', function() {
        var input = $(this).closest('.input-group').find('input');
        var icon = $(this).find('i');

        if (input.attr('type') === 'password') {
            input.attr('type', 'text');
            icon.removeClass('typcn-eye').addClass('typcn-eye-outline');
        } else {
            input.attr('type', 'password');
            icon.removeClass('typcn-eye-outline').addClass('typcn-eye');
        }
    });

    // Show file name when file is selected
    $(document).on('change', '.custom-file-input', function() {
        var fileName = $(this).val().split('\\').pop();
        $(this).next('.custom-file-label').html(fileName);
    });
</script>

@endsection
