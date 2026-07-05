@extends('dashboard')
@section('admin')
    <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">USERS</h4>

                            <div class="page-title-right">
                                <ol class="breadcrumb m-0">
                                    <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                    <li class="breadcrumb-item active">Edit User</li>
                                </ol>
                            </div>

                        </div>
                    </div>
                </div>
                <!-- end page title -->

                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-body">
                                @error('name')
                                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                        <i class="mdi mdi-block-helper me-2"></i>
                                        {{ $message }}
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @enderror


                                <h4 class="card-title">Edit User </h4>
                                <form action="{{ route('user.update') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="id" value="{{ $user->id }}">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Username:</label>
                                                <input type="text" name="name" value="{{ $user->name }}"
                                                    class="form-control" placeholder="Enter.." required>
                                            </div>
                                            <div class="form-group">
                                                <label for="">Phone:</label>
                                                <input type="number" name="phone" value="{{ $user->phone }}"
                                                    class="form-control" placeholder="Enter.." required>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label">Section:</label>
                                                <select class="form-control" name="section_id" required>
                                                    <option selected disabled value="">Select Section</option>
                                                 
                                                        @foreach ($sections as $section)
                                                            <option value="{{ $section->id }}"
                                                                {{ $section->id == $user->section_id ? 'selected' : '' }}>
                                                                {{ $section->name }}</option>
                                                        @endforeach
                                                      
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="form-group">
                                                <label for="">Email:</label>
                                                <input type="email" name="email" value="{{ $user->email }}"
                                                    class="form-control" placeholder="Enter.." required>
                                            </div>
                                            <div class="form-group">
                                                <label class="form-control-label">Role: </label>
                                                <select class="form-control select2_demo_1" name="roles" required>
                                                    <option selected disabled value="">Select Role</option>
                                                    @foreach ($roles as $role)
                                                        <option value="{{ $role->name }}"
                                                            {{ $user->hasRole($role->name) ? 'selected' : '' }}>
                                                            {{ $role->name }}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                        </div>

                                    </div>


                                    <div class="text-center mt-3">
                                        <button type="submit" class="btn btn-primary"> <i class="fa fa-check-circle"></i>
                                            Save Changes </button>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div> <!-- end col -->
                </div> <!-- end row -->
            </div> <!-- container-fluid -->
        </div>


        @include('body.footer')

    </div>
    <script>
        document.getElementById('selectAllForums').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.forum-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    </script>
@endsection
