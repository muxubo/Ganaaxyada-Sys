
@extends('dashboard')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

      
 
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Profile</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item active">Your Profile</li>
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
                           <form action="{{route('profile.store')}}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="row">
                                                <div class="col-md-4">
                                                       <img class="card-img-top img-fluid" id="showImage" style="width:300px; hight: 300px;" src="{{ (!empty($profile->photo)) ? url('upload/admin_image/'.$profile->photo) : url('upload/no_image.png') }}" alt="Profile Picture">
                                                </div>
                                                <div class="col-md-8">
                                                  <div class="form-group">
                                                    <label>Name:</label>
                                                    <input class="form-control" type="text" value="{{$profile->name}}" name="name" placeholder="Enter.." required>
                                                  </div>
                                                  <div class="form-group">
                                                    <label>Phone:</label>
                                                    <input class="form-control" type="number" value="{{$profile->phone}}" name="phone" placeholder="Enter.." required>
                                                  </div>
                                                  <div class="form-group">
                                                    <label>Email:</label>
                                                    <input class="form-control" type="email" value="{{$profile->email}}" name="email" placeholder="Enter.." readonly>
                                                  </div>
                                                   <div class="form-group">
                                                <label>Photo:</label>
                                                <input class="form-control" name="photo" id="image" type="file"  >
                                            </div>
                                                </div>
                                            </div>
                                           <div class="text-center">
                                            <div class="form-group">
                                                <button class="btn btn-success" type="submit"> <i class="mdi mdi-check-circle"></i> Save changes</button>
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

    <script type="text/javascript">
	
	$(document).ready(function(){
		$('#image').change(function(e){
			var reader = new FileReader();
			reader.onload =  function(e){
				$('#showImage').attr('src',e.target.result);
			}
			reader.readAsDataURL(e.target.files['0']);
		});
	});

</script>
    
</div>

@endsection









