@extends('dashboard')
@section('admin')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">
            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Kormeerka & Qiimaynta</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Bogga Hore</a></li>
                                <li class="breadcrumb-item active">Kormeerka & Qiimaynta</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Equipment Form -->
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <a href="{{ route('view.places', $places->id) }}" id="delete" class="btn btn-danger float-end ms-1">
                                <i class="mdi mdi-delete"></i> Delete
                            </a>
                           
                            <a href="{{ route('view.places',$places->id) }}" class="btn btn-primary float-end ms-1" ><i class="mdi mdi-square-edit-outline"></i> Edit</a>
                        
                            <h4 class="card-title">Faahfaahinta kormeerka</h4>
                            <div class="row" style="margin-top: 10mm;">
                                    <div class="col-md-6">
                                        <ul class="list-group list-group-bordered">
                                            <li class="list-group-item ">name:
                                                <span class="badge bg-primary float-end"><strong>{{$places['employee']['name'] ?? 'N/A'}}</strong></span>
                                            </li>
                                           
                                             <li class="list-group-item">
                                                phone:
                                                <span class="badge bg-primary" style="font-size: 13px; white-space: normal; word-wrap: break-word; display: inline-block; max-width: 100%;">
                                                    <strong>{{$places->shaqada_la_kormeerayo}}</strong>
                                                </span>
                                            </li>
                                           
                                             <li class="list-group-item">
                                                Institution:
                                                <span class="badge bg-primary" style="font-size: 13px; white-space: normal; word-wrap: break-word; display: inline-block; max-width: 100%;">
                                                    <strong>{{$places->id}}</strong>
                                                </span>
                                            </li>

                                           
                                             <li class="list-group-item">
                                                Place:
                                                <span class="badge bg-primary" style="font-size: 13px; white-space: normal; word-wrap: break-word; display: inline-block; max-width: 100%;">
                                                    <strong>{{$places->id}}</strong>
                                                </span>
                                            </li>

                                           <li class="list-group-item">
                                                Created at:
                                                <span class="badge bg-primary" style="font-size: 13px; white-space: normal; word-wrap: break-word; display: inline-block; max-width: 100%;">
                                                    <strong>{{$places->id}}</strong>
                                                </span>
                                            </li>


                                        </ul>
                                    </div>
                                    <div class="col-md-6">
                                        <ul class="list-group list-group-bordered">
                                           
                                            <li class="list-group-item">
                                                Faahfaahinta waxyaabaha la qabtay:
                                                <span class="badge bg-primary" style="font-size: 13px; white-space: normal; word-wrap: break-word; display: inline-block; max-width: 100%;">
                                                    <strong>{{$places->id}} Lorem ipsum dolor sit amet consectetur, adipisicing elit. Assumenda suscipit minima magni corrupti totam, fuga eum provident tempora odio accusamus esse est quis voluptate nulla.
                                                    </strong>
                                                </span>
                                            </li>
                                           
                                         
                                       
                                            
                                        </ul>
                                    </div>
                                    
                                </div>
                        </div>
                    </div>
                </div>
            </div> 
            <!-- Tranfer Modal -->
           

        </div>
    </div>

    @include('body.footer')

</div>


@endsection