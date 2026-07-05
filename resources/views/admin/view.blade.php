@extends('dashboard')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.1/jquery.min.js"></script>

 <div class="content">

                    <!-- Start Content-->
                    <div class="container-fluid">
<!-- start page title -->
<div class="row">
                            <div class="col-12">
                                <div class="page-title-box">
                                    <div class="page-title-right">
                                        <ol class="breadcrumb m-0">
                                            <li class="breadcrumb-item"><a href="javascript: void(0);"> Profile</a></li>
                                            
                                        </ol>
                                    </div>
                                    <h4 class="page-title">Your Profile</h4>
                                </div>
                            </div>
                        </div>     
                        <!-- end page title -->
                    <br>
                        
                        <div class="row">        
                              <div class="col-lg-4">
                                          <div class="card bg-pattern">
                                              <div class="card-body">
                                            
                                                  <br>
                                                  <br>
                                                
                                                  <div class="text-center">
                                                  <img id="showImage" src="{{ (!empty($adminData->photo)) ? url('upload/admin_image/'.$adminData->photo) : url('upload/no_image.jpg') }}" alt="logo" class="avatar-xl rounded-circle mb-3">
                                                      <h4 class="mb-1 font-20">{{ $adminData->name }}</h4>
                                                      <p class="mb-1  font-14">{{ $adminData->email }}</p>
                                                      <p class="mb-1  font-14">{{ $adminData->phone }}</p>
                                                  </div>
              
                                                
                                                 
              
                                                  
                                              </div>
                                          </div> <!-- end card -->
                               </div><!-- end col -->
          
                              <div class="col-lg-8">
                                <div class="card bg-pattern">
                                    <div class="card-body">
                                              <form method="post" action="{{route('admin.profile.store')}}" enctype="multipart/form-data">
                                                      @csrf
                                                      <input type="hidden" name="id" value="{{ $adminData->id }}">
                                                  <div class="row">
                                                
                                                          <div class="col-md-6">
                                                              <div class="mb-3">
                                                                  <label for="firstname" class="form-label">Name</label>
                                                                  <input type="text" name="name" class="form-control" placeholder="Enter.." id="firstname" value="{{ $adminData->name }}" required>
                                                              </div>
                                                              <div class="mb-3">
                                                                  <label for="lastname" class="form-label">Phone</label>
                                                                  <input type="number" name="phone" class="form-control" placeholder="Enter.." id="lastname"  value="{{ $adminData->phone }}" required>
                                                              </div>
                                                          </div>
          
                                                          <div class="col-md-6">
                                                          <div class="mb-3">
                                                                  <label for="lastname" class="form-label">Email</label>
                                                                  <input type="email" name="email" class="form-control" placeholder="Enter.." id="lastname"  value="{{ $adminData->email }}" required>
                                                              </div>
                                                          <div class="mb-3">
                                                              <label for="example-fileinput" class="form-label">Photo</label>
                                                              <input type="file" name="photo" id="image" class="form-control">
                                                          </div>
                                                          </div>
                                                              <div class="text-center">
                                                                  <button type="submit" class="btn btn-success waves-effect waves-light mt-2"><i class="mdi mdi-content-save"></i> Save changes</button>
                                                              </div>
                                                              <hr>
                     
                                                  </div>
                                              </form>
                                    </div>
                                </div> <!-- end card -->
                              </div><!-- end col -->
                        </div>




   

                    </div> <!-- container -->

                </div> <!-- content -->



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







@endsection