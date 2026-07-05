@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0">Edit Punishment</h4>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="{{ route('update.punishments') }}">
                            @csrf
                            <input type="hidden" name="id" value="{{ $punishments->id }}">
                            
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">GV Number</label>
                                <div class="col-sm-10">
                                    <input name="gv" class="form-control" type="text" value="{{ $punishments->gv }}" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Received By</label>
                                <div class="col-sm-10">
                                    <input name="received_by" class="form-control" type="text" value="{{ $punishments->received_by }}" required>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Description</label>
                                <div class="col-sm-10">
                                    <textarea name="description" class="form-control" rows="3">{{ $punishments->description }}</textarea>
                                </div>
                            </div>

                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Date</label>
                                <div class="col-sm-10">
                                    <input name="date" class="form-control" type="date" value="{{ $punishments->date }}" required>
                                </div>
                            </div>

                            <input type="submit" class="btn btn-info waves-effect waves-light" value="Update Punishment">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection