

@extends('dashboard')
@section('admin')

      
 
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Users</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item active">Users</li>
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
                         
                             <a href="{{ route('add.user') }}"  class="btn btn-primary float-end" ><i class="mdi mdi-plus-circle-outline"></i> Add New</a>
                            <h4 class="card-title">All Users</h4>
                            <br>
                        <div class="table-responsive">
                            <table class="table " id="datatable" >
                                <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Image</th>
                                    <th>Username</th>
                                    <th>Email</th>
                                    <th>Section</th>
                                    <th>Role</th>
                                    <th>Created at</th>
                                     <th style="text-align: right;">Action</th>
                                </tr>
                                </thead>


                                <tbody>
                                    @foreach($users as $key=> $item)
                                        <tr>
                                            <td>{{ $key+1 }}</td> 
                                            <td><img src="{{ (!empty($item->photo)) ? url('upload/admin_image/'.$item->photo):url('upload/admin_image/no_image.png') }}" style="width: 50px; height:50px;" >  </td>
                                            <td>{{$item->name}}</td>
                                            <td>{{$item->email}}</td>
                                            <td>{{$item['sections']['name'] ?? 'N/A'}}</td>
                                             <td> 
                                                @foreach($item->roles as $role)
                                                    <span class="badge badge-pill bg-danger"> {{ $role->name }} </span>
                                                @endforeach
                                            </td>
                                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y H:i:s') }}</td>
                                            <td style="text-align: right;">
                                                <div class="btn-group">
                                                <button type="button" class="btn btn-primary dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">Action <i class="mdi mdi-chevron-down"></i></button>
                                                <div class="dropdown-menu" style="">
                                                    <a class="dropdown-item"  href="{{ route('edit.user',$item->id) }}"> <i class="mdi mdi-square-edit-outline"></i> Edit</a>
                                                    <a class="dropdown-item"  href="" data-bs-toggle="modal" data-bs-target="#resetModal{{$item->id}}"> <i class="mdi mdi-key"></i> Reset</a>
                                                    <div class="dropdown-divider"></div>
                                                    <a class="dropdown-item"  id="delete" href="{{ route('delete.user',$item->id) }}"> <i class="mdi mdi-delete"></i> Delete</a>
                                                </div>
                                            </div>
                                            </td>
                                        </tr>
                                        <div id="resetModal{{$item->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="myModalLabel">Reset Password</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                        <div class="modal-body">
                                                            <form action="{{route('reset.user.password',$item->id)}}" method="POST">
                                                                        @csrf
                                                                        <div class=" form-group">
                                                                            <label>New Password:</label>
                                                                            <input class="form-control" type="text"  name="password" placeholder="Enter..." required>
                                                                        </div>
                                                        </div>
                                                            <div class="modal-footer">
                                                                <button type="button" class="btn btn-light waves-effect" data-bs-dismiss="modal">Close</button>
                                                                <button type="submit" class="btn btn-primary"> <i class="mdi mdi-lock-open-variant"></i> Reset Password</button>
                                                            </div>
                                                        </form>
                                                </div><!-- /.modal-content -->
                                            </div><!-- /.modal-dialog -->
                                        </div>
                                        @endforeach
                                </tbody>
                            </table>
                        </div>
                        </div>
                    </div>
                </div> <!-- end col -->
            </div> <!-- end row -->
        </div> <!-- container-fluid -->
    </div>
    
    @include('body.footer')
    
</div>

@endsection

