@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Order Details</h4>
                    <div class="page-title-right">
                        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm">Back</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Pickup & Delivery --}}
        <div class="row row-cols-1 row-cols-lg-2 g-3 mb-3">
            <div class="col">
                <div class="card border-primary h-100">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-store me-2"></i>Pickup</h5>
                        <small class="opacity-75">Restaurant / collection point</small>
                    </div>
                    <div class="card-body">
                        @forelse($pickupGroups as $pickup)
                            <div class="{{ !$loop->last ? 'mb-4 pb-3 border-bottom' : '' }}">
                                <h6 class="text-primary mb-2">{{ $pickup['name'] }}</h6>
                                @if($pickup['address'])
                                    <p class="mb-1"><i class="fas fa-map-marker-alt text-muted me-2"></i>{{ $pickup['address'] }}</p>
                                @endif
                                @if($pickup['phone'])
                                    <p class="mb-2"><i class="fas fa-phone text-muted me-2"></i>{{ $pickup['phone'] }}</p>
                                @endif
                                <p class="mb-1 text-muted small">Items to collect:</p>
                                <ul class="list-unstyled mb-0">
                                    @foreach($pickup['items'] as $item)
                                        <li>
                                            <span class="badge bg-light text-dark">{{ $item->product->name ?? 'Item' }}</span>
                                            × {{ $item->qty }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @empty
                            <p class="text-muted mb-0">No pickup location available.</p>
                        @endforelse
                    </div>
                </div>
            </div>

            <div class="col">
                <div class="card border-success h-100">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0"><i class="fas fa-shipping-fast me-2"></i>Delivery</h5>
                        <small class="opacity-75">Customer destination</small>
                    </div>
                    <div class="card-body">
                        <table class="table table-sm table-borderless mb-0">
                            <tr>
                                <th width="40%">Customer</th>
                                <td>{{ $order->name }}</td>
                            </tr>
                            <tr>
                                <th>Phone</th>
                                <td>{{ $order->phone }}</td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td>{{ $order->email }}</td>
                            </tr>
                            <tr>
                                <th>Address</th>
                                <td>{{ $order->address }}</td>
                            </tr>
                            @if($order->street_address)
                            <tr>
                                <th>Street</th>
                                <td>{{ $order->street_address }}</td>
                            </tr>
                            @endif
                            @if($order->area)
                            <tr>
                                <th>Area</th>
                                <td>{{ $order->area }}</td>
                            </tr>
                            @endif
                            @if($order->instructions)
                            <tr>
                                <th>Instructions</th>
                                <td>{{ $order->instructions }}</td>
                            </tr>
                            @endif
                            <tr>
                                <th>Order Date</th>
                                <td>{{ $order->order_date }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Dispatch / Driver --}}
        <div class="row mb-3">
            <div class="col-12">
                <div class="card border-warning">
                    <div class="card-header bg-warning">
                        <h5 class="mb-0"><i class="fas fa-motorcycle me-2"></i>Dispatch — Assigned Driver</h5>
                    </div>
                    <div class="card-body">
                        @php
                            $dispatchDriver = $order->driver ?? $pendingDispatchDriver ?? null;
                            $dispatchPending = $dispatchDriver && !$order->driver;
                        @endphp
                        @if($dispatchDriver)
                            <div class="row align-items-center">
                                <div class="col-md-8">
                                    <h5 class="mb-2">{{ $dispatchDriver->name }}</h5>
                                    <p class="mb-1"><i class="fas fa-phone me-2 text-muted"></i>{{ $dispatchDriver->phone_number ?? $dispatchDriver->phone ?? '—' }}</p>
                                    <p class="mb-1"><i class="fas fa-id-card me-2 text-muted"></i>License: {{ $dispatchDriver->licence_number ?? '—' }}</p>
                                    <p class="mb-1"><i class="fas fa-car me-2 text-muted"></i>{{ $dispatchDriver->vehicle_type ?? $dispatchDriver->vehicle ?? '—' }}</p>
                                    @if($dispatchPending)
                                        <span class="badge bg-warning mt-2">Awaiting driver confirmation (WhatsApp)</span>
                                    @else
                                        <span class="badge bg-success mt-2">Assigned for dispatch</span>
                                    @endif
                                </div>
                                <div class="col-md-4 text-md-end">
                                    <img src="{{ asset('upload/admin_images/biker.png') }}" alt="Driver" class="img-fluid" style="max-height: 100px;">
                                </div>
                            </div>
                        @else
                            <div class="alert alert-warning mb-3">
                                <i class="fas fa-exclamation-triangle me-2"></i>No driver assigned yet. Assign a driver to dispatch this order via WhatsApp.
                            </div>
                            @if(in_array(strtolower($order->status), ['active', 'processing', 'pending']) && !$pendingDispatchDriver)
                                <form method="post" action="{{ route('assign.driver', $order->id) }}">
                                    @csrf
                                    <div class="row g-2 align-items-end">
                                        <div class="col-md-8">
                                            <label class="form-label">Select driver to dispatch</label>
                                            <select name="driver_id" class="form-select" required>
                                                <option value="" disabled selected>Choose a driver</option>
                                                @forelse($drivers as $driver)
                                                    <option value="{{ $driver->id }}">
                                                        {{ $driver->name }} — {{ $driver->phone_number ?? $driver->phone }}
                                                    </option>
                                                @empty
                                                    <option value="" disabled>No active drivers</option>
                                                @endforelse
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <button type="submit" class="btn btn-primary w-100">
                                                <i class="fab fa-whatsapp me-1"></i> Assign & Notify
                                            </button>
                                        </div>
                                    </div>
                                </form>
                            @else
                                <p class="text-muted mb-0">Driver assignment is not available for orders with status: <strong>{{ $order->status }}</strong>.</p>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>

       
       <!-- <div class="row row-cols-1 row-cols-lg-2 g-3 mb-3">
            <div class="col">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Order Summary <span class="text-danger">Invoice: {{ $order->invoice_no }}</span></h4>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered mb-0">
                            <tbody>
                                <tr>
                                    <th width="50%">Account Name</th>
                                    <td>{{ $order->user->name ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <th>Payment</th>
                                    <td>{{ $order->payment_method }}</td>
                                </tr>
                                <tr>
                                    <th>Transaction ID</th>
                                    <td>{{ $order->transaction_id ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th>Amount</th>
                                    <td>${{ $order->amount }}</td>
                                </tr>
                                <tr>
                                    <th>Status</th>
                                    <td><span class="badge bg-success text-uppercase">{{ $order->status }}</span></td>
                                </tr>
                                @if($order->delivery_time)
                                <tr>
                                    <th>Delivery Time</th>
                                    <td>{{ $order->delivery_time }}</td>
                                </tr>
                                @endif
                                @if($order->delivered_date)
                                <tr>
                                    <th>Delivered At</th>
                                    <td>{{ $order->delivered_date }}</td>
                                </tr>
                                @endif
                                <tr>
                                    <th>Actions</th>
                                    <td>
                                        @if($order->status == 'Pending')
                                            <a href="{{ route('pening_to_confirm', $order->id) }}" class="btn btn-success btn-sm" id="confirmOrder">Activate Order</a>
                                        @elseif($order->status == 'active')
                                            <a href="{{ route('confirm_to_processing', $order->id) }}" class="btn btn-success btn-sm" id="processingOrder">Mark Processing</a>
                                        @elseif($order->status == 'processing')
                                            <a href="{{ route('processing_to_deliverd', $order->id) }}" class="btn btn-success btn-sm" id="deliverdOrder">Mark Delivered</a>
                                        @endif
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>!-->

        {{-- Order items --}}
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Order Items</h4>
                    </div>
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th>Image</th>
                                    <th>Product</th>
                                    <th>Restaurant</th>
                                    <th>Code</th>
                                    <th>Qty</th>
                                    <th>Price</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orderItem as $item)
                                    <tr>
                                        <td><img src="{{ asset($item->product->image) }}" style="width:50px; height:50px" alt=""></td>
                                        <td>{{ $item->product->name }}</td>
                                        <td>
                                            @if ($item->client_id == null && (!$item->product || !$item->product->client_id))
                                                Owner
                                            @else
                                                {{ $item->product->client->name ?? '—' }}
                                            @endif
                                        </td>
                                        <td>{{ $item->product->code }}</td>
                                        <td>{{ $item->qty }}</td>
                                        <td>
                                            ${{ $item->price }}<br>
                                            <small>Line total: ${{ $item->price * $item->qty }}</small>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="card-body border-top">
                            <h5 class="mb-0">Total Price: ${{ number_format($totalPrice, 2) }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
