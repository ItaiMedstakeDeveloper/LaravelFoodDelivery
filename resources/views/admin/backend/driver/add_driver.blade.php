@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Add Driver</h4>
                        <form method="post" action="{{ route('driver.store') }}">
                            @csrf
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Driver Name</label>
                                <div class="col-sm-10">
                                    <input name="name" class="form-control" type="text" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Phone Number</label>
                                <div class="col-sm-10">
                                    <input name="phone_number" class="form-control" type="text" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Licence Number</label>
                                <div class="col-sm-10">
                                    <input name="licence_number" class="form-control" type="text" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Vehicle Type</label>
                                <div class="col-sm-10">
                                    <select name="vehicle_type" class="form-select" required>
                                        <option selected disabled>Select Vehicle Type</option>
                                        <option value="Bike">Bike</option>
                                        <option value="Car">Car</option>
                                        <option value="Truck">Truck</option>
                                        <option value="Scooter">Scooter</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Driver Status</label>
                                <div class="col-sm-10">
                                    <select name="status" class="form-select">
                                        <option value="active" selected>Active</option>
                                        <option value="suspended">Suspended</option>
                                    </select>
                                </div>
                            </div>
                            <input type="submit" class="btn btn-info waves-effect waves-light" value="Add Driver">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
