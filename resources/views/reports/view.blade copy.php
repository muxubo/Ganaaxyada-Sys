@extends('dashboard')
@section('admin')

<div class="main-content">
    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0">Reports</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript:void(0);">Dashboard</a></li>
                                <li class="breadcrumb-item active">Reports</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Add Equipment Form -->
           
                <div class="row">
                     <div class="col-md-6">
                        <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Your Forum Reports</h4>
                                     <form action="{{ route('your.forum.report.pdf') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Start Date:</label>
                                                    <input type="date" name="start_date" class="form-control" min="{{date('2025-08-10')}}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>End Date:</label>
                                                    <input type="date" name="end_date" class="form-control"  value="{{date('Y-m-d')}}" required>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="text-center mt-3" >
                                     <button type="submit" class="btn btn-primary" style="margin-top: -1mm;"><i class="mdi mdi-note-search" style="font-size: 15px;"></i> Generate</button>
                                </div>
                                     </form>
                                </div>
                        </div>
                    </div>
                     <div class="col-md-6">
                        <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Your Section Reports</h4>
                                     <form action="{{ route('your.section.report.pdf') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>Start Date:</label>
                                                    <input type="date" name="start_date" class="form-control" min="{{date('2025-08-10')}}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="form-group">
                                                    <label>End Date:</label>
                                                    <input type="date" name="end_date" class="form-control"  value="{{date('Y-m-d')}}" required>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="text-center mt-3" >
                                     <button type="submit" class="btn btn-primary" style="margin-top: -1mm;"><i class="mdi mdi-note-search" style="font-size: 15px;"></i> Generate</button>
                                </div>
                                     </form>
                                </div>
                        </div>
                    </div>
                   
                </div>

                <div class="row">
                    <div class="col-md-12">
                        <div class="card">
                                <div class="card-body">
                                    <h4 class="card-title">Activity Reports by Section</h4>
                                     <form action="{{ route('report.by.section.pdf') }}" method="POST">
                                        @csrf
                                        <div class="row">
                                            <div class="col-md-6">
                                                 <div class="form-group">
                                                    <label class="form-control-label">Section: </label>
                                                    <select class="form-control select2" name="section_id" required>
                                                                <option selected disabled value="">Select Section</option>
                                                                @foreach($offices as $item)
                                                                    <option value="{{ $item->id }}"> {{ $item->name }}</option>
                                                                @endforeach
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>Start Date:</label>
                                                    <input type="date" name="start_date" class="form-control" min="{{date('2025-08-10')}}" required>
                                                </div>
                                            </div>
                                            <div class="col-md-3">
                                                <div class="form-group">
                                                    <label>End Date:</label>
                                                    <input type="date" name="end_date" class="form-control" value="{{date('Y-m-d')}}" required>
                                                </div>
                                            </div>
                                        </div>
                                         <div class="text-center mt-3" >
                                     <button type="submit" class="btn btn-primary" style="margin-top: -1mm;"><i class="mdi mdi-note-search" style="font-size: 15px;"></i> Generate</button>
                                </div>
                                     </form>
                                </div>
                        </div>
                    </div>
                </div>
       
            </div>

        </div>
    </div>

    @include('body.footer')



@endsection
