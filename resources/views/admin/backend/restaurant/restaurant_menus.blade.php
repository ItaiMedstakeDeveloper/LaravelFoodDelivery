@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-sm-0 font-size-18">Menus for <span class="text-primary">{{ $restaurant->name }}</span></h4>
                        <p class="text-muted mt-2">Manage all menus for this restaurant</p>
                    </div>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="{{ route('approve.restaurant') }}">Restaurants</a></li>
                            <li class="breadcrumb-item active">Menus</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menus Table -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-light border-bottom">
                        <div class="d-flex align-items-center justify-content-between">
                            <h5 class="card-title mb-0">
                                <i class="mdi mdi-menu me-2 text-primary"></i>Total Menus: <span class="badge rounded-pill bg-info">{{ count($menus) }}</span>
                            </h5>
                            <a href="{{ route('admin.add.menu', $restaurant->id) }}" class="btn btn-primary btn-sm">
                                <i class="mdi mdi-plus me-1"></i> Add New Menu
                            </a>
                        </div>
                    </div>

                    <div class="card-body">
                        @if (count($menus) > 0)
                            <div class="table-responsive">
                                <table class="table table-hover table-bordered mb-0">
                                    <thead class="table-light">
                                        <tr>
                                            <th style="width: 5%;">ID</th>
                                            <th style="width: 25%;">Restaurant</th>
                                            <th style="width: 25%;">Menu Name</th>
                                            <th style="width: 20%;">Image</th>
                                            <th style="width: 10%;">Products</th>
                                            <th style="width: 15%;">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach ($menus as $menu)
                                            <tr>
                                                <td>
                                                    <span class="badge bg-secondary">{{ $menu->id }}</span>
                                                </td>
                                                <td>
                                                    <span class="text-primary font-weight-bold">{{ $restaurant->name }}</span>
                                                </td>
                                                <td>
                                                    <h6 class="mb-0">{{ $menu->menu_name }}</h6>
                                                </td>
                                                <td>
                                                    @if ($menu->image)
                                                        <img src="{{ asset($menu->image) }}" alt="{{ $menu->menu_name }}" style="height: 50px; width: auto; border-radius: 4px;">
                                                    @else
                                                        <span class="text-muted">No Image</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    <span class="badge bg-info">{{ $menu->products()->count() }} items</span>
                                                </td>
                                                <td>
                                                    <a href="{{ route('admin.edit.menu', $menu->id) }}" class="btn btn-info btn-sm" title="Edit Menu">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <a href="{{ route('admin.delete.menu', $menu->id) }}" class="btn btn-danger btn-sm" title="Delete Menu" id="delete">
                                                        <i class="fas fa-trash-alt"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info" role="alert">
                                <i class="fas fa-info-circle me-2"></i>No menus created yet for this restaurant.
                                <a href="{{ route('admin.add.menu', $restaurant->id) }}" class="alert-link">Create one now</a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Back Button -->
        <div class="row mt-3">
            <div class="col-12">
                <a href="{{ route('approve.restaurant') }}" class="btn btn-secondary">
                    <i class="mdi mdi-arrow-left me-1"></i> Back to Restaurants
                </a>
            </div>
        </div>
    </div>
</div>

@endsection
