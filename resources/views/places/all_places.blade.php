@extends('dashboard')
@section('admin')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Places</h4>

                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item active">Places</li>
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
                         
                             <a href="{{ route('add.places') }}"  class="btn btn-primary float-end" ><i class="mdi mdi-plus-circle-outline"></i> Add New</a>
                            <h4 class="card-title">All Places</h4>
                            <br>
                        <div class="table-responsive">
                            <table class="table " id="datatable" >
                                <thead>
                                <tr>
                                    <th>SL</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Institution</th>
                                    <th>Place</th>
                                    <th>Created at</th>
                                     <th style="text-align: right;">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                    @foreach($places as $key=> $item)
                                        <tr>
                                            <td>{{ $key+1 }}</td> 
                                           
                                            <td>{{$item->name}}</td>
                                            <td>{{$item->phone}}</td>
                                            <td>{{$item->instition}}</td>
                                            <td>{{$item->place}}</td>
                                            <td>{{ \Carbon\Carbon::parse($item->reg_date)->format('d F Y') }}</td>
                                            <td style="text-align: right;">
                                                <a href="{{ route('view.places',$item->id) }}"  class="btn btn-primary float-end" ><i class="mdi mdi-eye"></i> View</a>
                                                <a href="{{ route('edit.places', $item->id) }}" class="btn btn-info btn-sm" title="Edit"><i class="mdi mdi-pencil"></i> Edit</a>
                                                <a href="{{ route('delete.places', $item->id) }}" class="btn btn-danger btn-sm" id="delete" title="Delete"><i class="mdi mdi-trash-can"></i> Delete</a>
                                            </td>
                                        </tr>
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

