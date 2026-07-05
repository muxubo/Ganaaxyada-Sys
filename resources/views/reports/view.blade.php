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

                 @if (Auth::user()->can('report.by.section'))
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
                @endif
       
            </div>

        </div>
    </div>

    @include('body.footer')







       <!-- ========================================================================= -->
    <div class="row mt-4">

        <!-- 1. Places Reports Form -->
        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card shadow-sm sm:rounded-lg">
                <div class="card-body p-4">
                    <h5 class="font-semibold text-lg mb-4" style="color: #495057;">Your Places Reports</h5>
                    <form action="{{ route('reports.places') }}" method="GET">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label text-sm font-medium">Start Date:</label>
                                <input type="date" name="start_date" class="form-control rounded-md border-gray-300">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label text-sm font-medium">End Date:</label>
                                <input type="date" name="end_date" value="{{ date('Y-m-d') }}" class="form-control rounded-md border-gray-300">
                            </div>
                        </div>
                        <div class="text-end mt-2">
                            <button type="submit" class="btn btn-primary bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm w-100">
                                <i class="ri-file-chart-line align-middle me-1"></i> Generate Places Report
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 2. Category Reports Form -->
        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card shadow-sm sm:rounded-lg">
                <div class="card-body p-4">
                    <h5 class="font-semibold text-lg mb-4" style="color: #495057;">Your Category Reports</h5>
                    <form action="{{ route('reports.category') }}" method="GET">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label text-sm font-medium">Start Date:</label>
                                <input type="date" name="start_date" class="form-control rounded-md border-gray-300">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label text-sm font-medium">End Date:</label>
                                <input type="date" name="end_date" value="{{ date('Y-m-d') }}" class="form-control rounded-md border-gray-300">
                            </div>
                        </div>
                        <div class="text-end mt-2">
                            <button type="submit" class="btn btn-primary bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm w-100">
                                <i class="ri-file-chart-line align-middle me-1"></i> Generate Category Report
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- 3. Punishments Reports Form -->
        <div class="col-xl-6 col-md-12 mb-4">
            <div class="card shadow-sm sm:rounded-lg">
                <div class="card-body p-4">
                    <h5 class="font-semibold text-lg mb-4" style="color: #495057;">Your Punishments Reports</h5>
                    <form action="{{ route('reports.punishments') }}" method="GET">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <label class="form-label text-sm font-medium">Start Date:</label>
                                <input type="date" name="start_date" class="form-control rounded-md border-gray-300">
                            </div>
                            <div class="col-6 mb-3">
                                <label class="form-label text-sm font-medium">End Date:</label>
                                <input type="date" name="end_date" value="{{ date('Y-m-d') }}" class="form-control rounded-md border-gray-300">
                            </div>
                        </div>
                        <div class="text-end mt-2">
                            <button type="submit" class="btn btn-primary bg-blue-600 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm w-100">
                                <i class="ri-file-chart-line align-middle me-1"></i> Generate Punishments Report
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

    </div>
    <!-- ========================================================================= -->

@endsection
