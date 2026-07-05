
@extends('dashboard')
@section('admin')

      
 
<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Permissions</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item active">Permissions</li>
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
                            <button type="button" class="btn btn-primary waves-effect float-end waves-light" data-bs-toggle="modal" data-bs-target="#myModal"> <i class="mdi mdi-plus-circle-outline"></i> Add New</button>
                            
                            <h4 class="card-title">All Permissions</h4>
                            <br>
                        <div class="table-responsive">
                            <table class="table " id="datatable" >
                                <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Permission</th>
                                    <th>Group Name </th>
                                    <th>Created_at </th>
                                     <th style="text-align: right;">Action</th>
                                </tr>
                                </thead>


                                <tbody>
                                    @foreach($permissions as $key=> $item)
                                        <tr>
                                            <td>{{ $key+1 }}</td> 
                                            <td>{{$item->name}}</td>
                                            <td>{{$item->group_name}}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->created_at)->format('d M Y H:i:s') }}</td>
                                            <td style="text-align: right;">
                                                 <a href="" data-bs-toggle="modal" data-bs-target="#editModal{{$item->id}}" class="btn btn-primary" ><i class="mdi mdi-square-edit-outline"></i> Edit</a>
                                                 <a href="{{ route('delete.permission',$item->id) }}" id="delete" class="btn btn-danger" ><i class="mdi mdi-delete"></i> Delete</a>
                                            </td>
                                        </tr>
                                        <div id="editModal{{$item->id}}" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title" id="myModalLabel">Edit Data</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                            <form action="{{route('permission.update',$item->id)}}" method="POST">
                                                                        @csrf
                                                                    <div class=" form-group">
                                                                        <label>Name:</label>
                                                                        <input class="form-control" type="text" value="{{$item->name}}" name="name" placeholder="Enter..." required>
                                                                    </div>
                                                                    <div class="form-group">
                                                                        <label>Group Name:</label>
                                                                        <select class="form-control" name="group_name"  required >
                                                                            <option selected disabled value="" >Select Group Name</option>
                                                                            <option value="Departments" {{$item->group_name == 'Departments' ? 'selected' : ''}}>Departments</option>
                                                                            <option value="Sections" {{$item->group_name == 'Sections' ? 'selected' : ''}}>Sections</option>
                                                                            <option value="Forums" {{$item->group_name == 'Forums' ? 'selected' : ''}}>Forums</option>
                                                                            <option value="Meetings" {{$item->group_name == 'Meetings' ? 'selected' : ''}}>Meetings</option>
                                                                            <option value="Objectives" {{$item->group_name == 'Objectives' ? 'selected' : ''}}>Objectives</option>
                                                                            <option value="Reports" {{$item->group_name == 'Reports' ? 'selected' : ''}}>Reports</option>
                                                                            <option value="Role" {{$item->group_name == 'Role' ? 'selected' : ''}}>Role</option>
                                                                        </select>
                                                                    </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-light waves-effect" data-bs-dismiss="modal">Close</button>
                                                            <button type="submit" class="btn btn-primary">Save changes</button>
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

    <div id="myModal" class="modal fade" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="myModalLabel">Add New</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                        <form action="{{route('permission.store')}}" method="POST">
                                    @csrf
                                      <div class=" form-group">
                                            <label>Name:</label>
                                            <input class="form-control" type="text" name="name" placeholder="Enter..." required>
                                        </div>
                                        <div class="form-group">
                                            <label>Group Name:</label>
                                            <select class="form-control" name="group_name"  required >
                                                <option selected disabled value="" >Select Group Name</option>
                                                <option value="Departments">Departments</option>
                                                <option value="Sections">Sections</option>
                                                <option value="Forums">Forums</option>
                                                <option value="Meetings">Meetings</option>
                                                <option value="Objectives">Objectives</option>
                                                <option value="Reports">Reports</option>
                                                <option value="Role">Role</option>
                                            </select>
                                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-light waves-effect" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save info</button>
                    </div>
                    </form>
            </div><!-- /.modal-content -->
        </div><!-- /.modal-dialog -->
    </div>
    
    @include('body.footer')
    
</div>

@endsection


