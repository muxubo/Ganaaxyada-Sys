@extends('dashboard')
@section('admin')
 <div class="main-content">
        <div class="page-content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-12">
                        <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                            <h4 class="mb-sm-0">Punishment</h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                            <li class="breadcrumb-item active">Add Punishment</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Page Title -->

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title mb-4">Add Punishment</h4>

                        <form method="POST" action="{{ route('store.punishments') }}">
                            @csrf
                            
                            <!-- Tiirka 1aad: GV Number iyo Received By -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">GV Number:</label>
                                    <input type="text" name="gv" class="form-control" placeholder="Enter GV Number.." required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Received By:</label>
                                    <input type="text" name="received_by" class="form-control" placeholder="Enter Receiver Name.." required>
                                </div>
                            </div>

                            <!-- Tiirka 2aad: Reg Date iyo Description -->
                            <div class="row">
                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Reg Date:</label>
                                    <input type="date" name="date" class="form-control" required>
                                </div>

                                <div class="col-md-6 mb-3">
                                    <label class="form-label">Description:</label>
                                    <textarea name="description" class="form-control" rows="1" placeholder="Enter Description.."></textarea>
                                </div>
                            </div>

                            <!-- Batoonka Submit-ka oo buluug ah rasmiga ah -->
                            <div class="mt-3">
                                <button type="submit" class="btn btn-primary waves-effect waves-light">
                                    <i class="ri-checkbox-circle-line align-middle me-1"></i> Submit
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row -->

    </div> <!-- container-fluid -->
</div>

@endsection