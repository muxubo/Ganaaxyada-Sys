
@extends('dashboard')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

      
 
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Change Password</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item active">Change Password</li>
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
                                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                                </div>
                            @enderror
                            <form action="{{route('update.password')}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-sm-4 form-group">
                                                    <label>Current Password:</label>
                                                    <input class="form-control" type="text"  name="old_password" placeholder="Enter.." required>
                                                            @error('old_password')
                                                                    <span class="text-danger"> {{ $message }} </span>
                                                            @enderror
                                                </div>
                                                <div class="col-sm-4 form-group">
                                                    <label>New password:</label>
                                                    <input class="form-control" name="new_password"  type="password" placeholder="Enter.." required>
                                                        @error('new_password')
                                                          <span class="text-danger"> {{ $message }} </span>
                                                        @enderror
                                                </div>
                                                <div class="col-sm-4 form-group">
                                                    <label>Confirm New Passwod:</label>
                                                    <input class="form-control" name="new_password_confirmation"  type="password" placeholder="Enter.." required>
                                                </div>
                                            </div>
                                           
                                           <div class="text-center mt-3">
                                            <div class="form-group">
                                                <button class="btn btn-success" type="submit"> <i class="mdi mdi-check-circle"></i> Change Password</button>
                                            </div>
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

@endsection



