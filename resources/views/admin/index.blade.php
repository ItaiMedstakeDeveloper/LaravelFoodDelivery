@extends('admin.admin_dashboard')

@section('admin')
<div class="page-content">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <div>
                        <h4 class="mb-sm-0 font-size-18"><i class="mdi mdi-home me-2"></i>Welcome back, <span class="text-primary fw-bold">{{ Auth::guard('admin')->user()->name }}</span>!</h4>
                        <p class="text-muted mt-2">Here's what's happening currently with your business</p>
                    </div>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);"><i class="mdi mdi-home-outline"></i> Dashboard</a></li>
                            <li class="breadcrumb-item active">Overview</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>

        <!-- Key Stats Row -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <span class="text-muted d-block text-truncate mb-2">
                                    <i class="mdi mdi-package-box text-primary"></i> Total Orders
                                </span>
                                <h3 class="mb-2">
                                    <span class="counter-value" data-target="{{ $totalOrders }}">{{ $totalOrders }}</span>
                                </h3>
                                <div class="d-flex gap-2 flex-wrap">
                                    <span class="badge bg-dark text-white"><i class="mdi mdi-calendar-today"></i> Today: {{ $todaysOrders }}</span>
                                    <span class="badge bg-dark text-white"><i class="mdi mdi-calendar"></i> Yesterday: {{ $lastDayOrders }}</span>
                                </div>
                                <hr>
                                 <!--<div class="d-flex gap-2 flex-wrap">
                                    <span class="badge bg-success-subtle text-success"><i class="mdi mdi-calendar-today"></i> Delivered Orders: {{ $deliveredOrders }}</span>
                                    <span class="badge bg-danger-subtle text-info"><i class="mdi mdi-calendar"></i> Pending Orders: {{ $pendingOrders }}</span>
                                </div>!-->
                            </div>
                            <div class="avatar-lg rounded-lg bg-primary-subtle">
                                <i class="mdi mdi-package-variant-closed text-primary font-size-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <span class="text-muted d-block text-truncate mb-2">
                                    <i class="mdi mdi-chart-line text-success"></i> Last 10 Days
                                </span>
                                <h3 class="mb-2">
                                    <span class="counter-value" data-target="{{ $last10DaysOrders }}">{{ $last10DaysOrders }}</span>
                                </h3>
                                <p class="text-muted mb-0 small">Total order volume</p>
                            </div>
                            <div class="avatar-lg rounded-lg bg-success-subtle">
                                <i class="mdi mdi-trending-up text-success font-size-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <span class="text-muted d-block text-truncate mb-2">
                                    <i class="mdi mdi-bike text-warning"></i> Avg Delivery Time
                                </span>
                                <h3 class="mb-2">
                                    {{ number_format($avgDeliveryTime ?? 0, 1) }} <small>mins</small>
                                </h3>
                                <p class="text-muted mb-0 small">Based on delivered orders</p>
                            </div>
                            <div class="avatar-lg rounded-lg bg-warning-subtle">
                                <i class="mdi mdi-timer-outline text-warning font-size-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <span class="text-muted d-block text-truncate mb-2">
                                    <i class="mdi mdi-store text-info"></i> Total Restaurants
                                </span>
                                <h3 class="mb-2">{{ $restaurants }}</h3>
                                <p class="text-muted mb-0 small">Registered partners</p>
                            </div>
                            <div class="avatar-lg rounded-lg bg-info-subtle">
                                <i class="mdi mdi-store text-info font-size-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


         <!-- Key Stats Row -->
        <div class="row mb-4">
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <span class="text-muted d-block text-truncate mb-2">
                                    <i class="mdi mdi-package-box text-primary"></i> Total Drivers
                                </span>
                                <h3 class="mb-2">
                                    <span class="counter-value" data-target="{{ $drivers }}">{{ $drivers }}</span>
                                </h3>
                                <p class="text-muted mb-1 small">
                                    Latest: {{ $latestDriver?->name ?? 'No drivers yet' }}
                                    @if($latestDriver)
                                        @if($latestDriver->phone)
                                            <span class="text-muted">({{ $latestDriver->phone }})</span>
                                        @endif
                                    @endif
                                </p>
                                <a href="{{ route('add.driver') }}" class="btn btn-primary btn-sm px-3">
                                    <i class="mdi mdi-arrow-right me-1"></i> Add New Driver
                                </a>
                                <hr>
                                 <!--<div class="d-flex gap-2 flex-wrap">
                                    <span class="badge bg-success-subtle text-success"><i class="mdi mdi-calendar-today"></i> Delivered Orders: {{ $deliveredOrders }}</span>
                                    <span class="badge bg-danger-subtle text-info"><i class="mdi mdi-calendar"></i> Pending Orders: {{ $pendingOrders }}</span>
                                </div>!-->
                            </div>
                            <div class="avatar-lg rounded-lg bg-primary-subtle">
                                <i class="mdi mdi-package-variant-closed text-primary font-size-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <span class="text-muted d-block text-truncate mb-2">
                                    <i class="mdi mdi-forklift text-info"></i> Completed Trips
                                </span>
                                <h3 class="mb-2 text-info">{{ $completedTrips }}</h3>
                                <p class="text-muted mb-0 small">Today: {{ $todayCompletedTrips }}</p>
                            </div>
                            <div class="avatar-lg rounded-lg bg-info-subtle">
                                <i class="mdi mdi-forklift text-info font-size-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <span class="text-muted d-block text-truncate mb-2">
                                    <i class="mdi mdi-trophy text-primary"></i> Top Driver Today
                                </span>
                                <h3 class="mb-2 text-primary">{{ $topDriverToday?->name ?? 'No driver yet' }}</h3>
                                <p class="text-muted mb-0 small">Trips: {{ $topDriverToday?->today_delivered_count ?? 0 }}</p>
                            </div>
                            <div class="avatar-lg rounded-lg bg-primary-subtle">
                                <i class="mdi mdi-trophy text-primary font-size-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <span class="text-muted d-block text-truncate mb-2">
                                    <i class="mdi mdi-account-check text-success"></i> Active Drivers
                                </span>
                                <h3 class="mb-2 text-success">{{ $activeDrivers }}</h3>
                                <p class="text-muted mb-0 small">Ready for assignment</p>
                            </div>
                            <div class="avatar-lg rounded-lg bg-success-subtle">
                                <i class="mdi mdi-account-check text-success font-size-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xl-3 col-md-6">
                <div class="card card-h-100 shadow-sm border-0">
                    <div class="card-body">
                        <div class="d-flex align-items-center">
                            <div class="flex-grow-1">
                                <span class="text-muted d-block text-truncate mb-2">
                                    <i class="mdi mdi-account-off text-danger"></i> Suspended Drivers
                                </span>
                                <h3 class="mb-2 text-danger">{{ $suspendedDrivers }}</h3>
                                <p class="text-muted mb-0 small">Temporarily unavailable</p>
                            </div>
                            <div class="avatar-lg rounded-lg bg-danger-subtle">
                                <i class="mdi mdi-account-off text-danger font-size-24"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            </div>
            </div>
        </div>

        <!-- Recent Orders Section -->
        <div class="row">
            <div class="col-xl-12">
                <div class="card shadow-sm border-0">
                    <div class="card-header bg-light border-bottom">
                        <div class="d-flex align-items-center justify-content-between">
                            <h4 class="card-title mb-0">
                                <i class="mdi mdi-format-list-bulleted me-2 text-primary"></i>Recent Orders
                            </h4>
                            <div class="d-flex gap-2">
                                <a href="{{ route('admin.orders.export') }}" class="btn btn-success btn-sm">
                                    <i class="mdi mdi-download me-1"></i> Export CSV
                                </a>
                                <a href="{{ route('pending.order') }}" class="btn btn-primary btn-sm">
                                    <i class="mdi mdi-eye me-1"></i> View All
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover table-nowrap mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th><i class="mdi mdi-tag me-1"></i> Order ID</th>
                                        <th><i class="mdi mdi-account me-1"></i> Sender</th>
                                        <th><i class="mdi mdi-basket me-1"></i> Items</th>
                                        <th><i class="mdi mdi-phone me-1"></i> Phone</th>
                                        <th><i class="mdi mdi-bike me-1"></i> Driver</th>
                                        <th><i class="mdi mdi-information me-1"></i> Status</th>
                                        <th><i class="mdi mdi-currency-usd me-1"></i> Amount</th>
                                        <th class="text-center">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($recentOrders as $order)
                                    <tr class="border-bottom">
                                        <td>
                                            <span class="badge bg-info-subtle text-info">#{{ $order->order_number }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div>
                                                    <h6 class="mb-0 fw-semibold">{{ $order->name }}</h6>
                                                    <small class="text-muted">{{ $order->email ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-wrap gap-1">
                                                @foreach($order->OrderItems as $item)
                                                    <span class="badge bg-secondary-subtle text-secondary" title="{{ $item->product->name }}">
                                                        {{ substr($item->product->name, 0, 10) }}... (x{{ $item->qty }})
                                                    </span>
                                                @endforeach
                                            </div>
                                        </td>
                                        <td>
                                            <a href="tel:{{ $order->phone }}" class="text-primary text-decoration-none">
                                                {{ $order->phone }}
                                            </a>
                                        </td>
                                        <td>
                                            @if($order->driver)
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm rounded-circle bg-success-subtle me-2">
                                                        <span class="avatar-title text-success">
                                                            <i class="mdi mdi-bike"></i>
                                                        </span>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0 fw-semibold">{{ $order->driver->name }}</h6>
                                                        <small class="text-muted">{{ $order->driver->phone }}</small>
                                                    </div>
                                                </div>
                                            @else
                                                <span class="badge bg-warning-subtle text-warning">
                                                    <i class="mdi mdi-clock-outline me-1"></i> Not Assigned
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            @php
                                                $statusColor = match($order->status) {
                                                    'pending' => 'warning',
                                                    'delivered' => 'success',
                                                    'cancelled' => 'danger',
                                                    'processing' => 'info',
                                                    default => 'secondary'
                                                };
                                            @endphp
                                            <span class="badge bg-{{ $statusColor }}-subtle text-{{ $statusColor }} text-uppercase">
                                                {{ $order->status }}
                                            </span>
                                        </td>
                                        <td>
                                            <h6 class="mb-0 fw-semibold text-success">
                                                ${{ number_format($order->total_amount, 2) }}
                                            </h6>
                                        </td>
                                        <td class="text-center">
                                            <a href="{{ route('admin.order.details', $order->id) }}" class="btn btn-primary btn-sm btn-rounded" title="View details">
                                                <i class="mdi mdi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-5">
                                            <i class="mdi mdi-inbox-outline" style="font-size: 3rem;"></i>
                                            <p class="text-muted mt-2">No recent orders yet</p>
                                        </td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
            </div>
        </div>
    </div>
</div>
@endsection