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
                                        <button type="button" class="btn-close" data-bs-dismiss="alert"
                                            aria-label="Close"></button>
                                    </div>
                                @enderror


                                <h4 class="card-title">Add Place </h4>
                                <hr>
                                <form action="{{ route('store.places') }}" method="POST">
                                    @csrf
                                    <div class="row">
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">Responsible Name:</label>
                                                <input type="text" name="name" class="form-control"
                                                    placeholder="Enter.." required>
                                            </div>
                                            <div class="form-group">
                                                <label for="">Responsible Phone:</label>
                                                <input type="number" name="phone" class="form-control"
                                                    placeholder="Enter.." required>
                                            </div>
                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">Place:</label>
                                                <input type="text" name="place" class="form-control"
                                                    placeholder="Enter.." required>
                                            </div>
                                            <div class="form-group">
                                                <label for="">Reg Date:</label>
                                                <input type="date" name="reg_date" class="form-control"
                                                    placeholder="Enter.." required>
                                            </div>
                                           

                                        </div>
                                        <div class="col-md-4">
                                            <div class="form-group">
                                                <label for="">Institution:</label>
                                                <input type="text" name="instition" class="form-control"
                                                    placeholder="Enter.." required>
                                            </div>
                                           
                                        </div>
                                    </div>


                                    <div class="text-center mt-3">
                                        <button type="submit" class="btn btn-primary"> <i class="fa fa-check-circle"></i>
                                            Submit </button>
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
    <script>
        document.getElementById('selectAllForums').addEventListener('change', function() {
            const checkboxes = document.querySelectorAll('.forum-checkbox');
            checkboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    </script>
@endsection
