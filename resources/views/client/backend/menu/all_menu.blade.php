@extends('client.client_dashboard')
@section('client')

<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Manage Menus</h4>

                    <div class="page-title-right d-flex align-items-center gap-2">
                        <!-- Toggle Views -->
                        <div class="btn-group me-2" role="group" aria-label="View toggle">
                            <button type="button" class="btn btn-outline-primary active" id="btn-card-view">
                                <i class="bx bx-grid-alt align-middle me-1"></i> Cards
                            </button>
                            <button type="button" class="btn btn-outline-primary" id="btn-table-view">
                                <i class="bx bx-list-ul align-middle me-1"></i> Table
                            </button>
                        </div>
                        <a href="{{ route('add.menu') }}" class="btn btn-primary waves-effect waves-light">Add Menu</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Custom styling for cards -->
        <style>
            .menu-card {
                border: none;
                border-radius: 12px;
                overflow: hidden;
                transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05), 0 1px 3px rgba(0, 0, 0, 0.1);
                background: #fff;
                height: 100%;
                display: flex;
                flex-direction: column;
            }
            .menu-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 12px 20px rgba(0, 0, 0, 0.08), 0 4px 6px rgba(0, 0, 0, 0.04);
            }
            .menu-card-img-wrapper {
                height: 160px;
                overflow: hidden;
                position: relative;
                background-color: #f8f9fa;
            }
            .menu-card-img {
                width: 100%;
                height: 100%;
                object-fit: cover;
                transition: transform 0.5s ease;
            }
            .menu-card:hover .menu-card-img {
                transform: scale(1.05);
            }
            .menu-card-badge {
                position: absolute;
                top: 12px;
                right: 12px;
                background: rgba(0, 0, 0, 0.6);
                backdrop-filter: blur(5px);
                color: #fff;
                padding: 4px 10px;
                border-radius: 20px;
                font-size: 0.75rem;
                font-weight: 600;
                z-index: 2;
            }
            .menu-card-body {
                padding: 18px;
                display: flex;
                flex-direction: column;
                flex-grow: 1;
            }
            .menu-title {
                font-size: 1.15rem;
                font-weight: 700;
                color: #2c3e50;
                margin-bottom: 6px;
                line-height: 1.3;
            }
            .menu-card-body .actions {
                margin-top: auto;
                display: flex;
                gap: 8px;
                padding-top: 15px;
            }
            .actions .btn {
                flex: 1;
                font-size: 0.8rem;
                font-weight: 600;
                padding: 6px 12px;
            }
            .empty-state {
                text-align: center;
                padding: 60px 20px;
                background: #fff;
                border-radius: 12px;
                box-shadow: 0 4px 6px rgba(0, 0, 0, 0.02);
            }
        </style>

        <!-- CARD VIEW CONTAINER -->
        <div id="card-view-container">
            <div class="row">
                @forelse ($menu as $item)
                    <div class="col-xl-3 col-md-4 col-sm-6 mb-4">
                        <div class="menu-card">
                            <div class="menu-card-img-wrapper">
                                <span class="menu-card-badge">{{ $item->products->count() }} items</span>
                                <img src="{{ $item->image ? asset($item->image) : url('upload/no_image.jpg') }}" alt="{{ $item->menu_name }}" class="menu-card-img">
                            </div>
                            <div class="menu-card-body">
                                <h5 class="menu-title">{{ $item->menu_name }}</h5>
                                <p class="text-muted mb-0 font-size-13"><i class="bx bx-calendar-event align-middle me-1"></i>Created {{ $item->created_at ? $item->created_at->diffForHumans() : 'N/A' }}</p>
                                <div class="actions">
                                    <a href="{{ route('edit.menu', $item->id) }}" class="btn btn-outline-info waves-effect waves-light"><i class="bx bx-edit-alt align-middle me-1"></i>Edit</a>
                                    <a href="{{ route('delete.menu', $item->id) }}" class="btn btn-outline-danger waves-effect waves-light" id="delete"><i class="bx bx-trash align-middle me-1"></i>Delete</a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state">
                            <div class="avatar-lg mx-auto mb-3">
                                <div class="avatar-title bg-soft-primary text-primary display-5 rounded-circle">
                                    <i class="bx bx-food-menu"></i>
                                </div>
                            </div>
                            <h5>No Menus Added Yet</h5>
                            <p class="text-muted">Get started by creating your first restaurant menu categories.</p>
                            <a href="{{ route('add.menu') }}" class="btn btn-primary mt-2">Create Menu</a>
                        </div>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- TABLE VIEW CONTAINER (Hidden by default) -->
        <div id="table-view-container" style="display: none;">
            <div class="row">
                <div class="col-12">
                    <div class="card">
                        <div class="card-body">
                            <table id="datatable" class="table table-bordered dt-responsive nowrap w-100">
                                <thead>
                                    <tr>
                                        <th>Sl</th>
                                        <th>Menu Name</th>
                                        <th>Image</th>
                                        <th>Items Count</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($menu as $key => $item)
                                        <tr>
                                            <td>{{ $key + 1 }}</td>
                                            <td>{{ $item->menu_name }}</td>
                                            <td><img src="{{ $item->image ? asset($item->image) : url('upload/no_image.jpg') }}" alt="" style="width: 70px; height: 40px; object-fit: cover; border-radius: 4px;"></td>
                                            <td><span class="badge bg-soft-primary text-primary font-size-12">{{ $item->products->count() }} items</span></td>
                                            <td>
                                                <a href="{{ route('edit.menu', $item->id) }}" class="btn btn-info waves-effect waves-light">Edit</a>
                                                <a href="{{ route('delete.menu', $item->id) }}" class="btn btn-danger waves-effect waves-light" id="delete">Delete</a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnCardView = document.getElementById('btn-card-view');
        const btnTableView = document.getElementById('btn-table-view');
        const cardViewContainer = document.getElementById('card-view-container');
        const tableViewContainer = document.getElementById('table-view-container');

        btnCardView.addEventListener('click', function() {
            btnCardView.classList.add('active');
            btnTableView.classList.remove('active');
            cardViewContainer.style.display = 'block';
            tableViewContainer.style.display = 'none';
        });

        btnTableView.addEventListener('click', function() {
            btnTableView.classList.add('active');
            btnCardView.classList.remove('active');
            cardViewContainer.style.display = 'none';
            tableViewContainer.style.display = 'block';
        });
    });
</script>

@endsection