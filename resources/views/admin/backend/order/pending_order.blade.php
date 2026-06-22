@extends('admin.admin_dashboard')
@section('admin') 

<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Orders <span class="badge bg-dark ms-2">Pending: {{ $numberOfPending }}</span> <span class="badge bg-dark ms-2">Delivered: {{ $numberOfActivated }}</span></h4>

                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                           
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <div class="row mb-3">
                            <div class="col-md-4">
                                <input type="text" id="orderSearch" class="form-control" placeholder="Search by Order Name...">
                            </div>
                        </div>

                        <table id="datatable" class="table table-bordered dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Restaurant</th>
                                    <th>Full Name</th>
                                    <th>Items & Qty</th>
                                    <th>Instructions</th>
                                    <th>Street & Area</th>
                                    <th>Driver Who Delivered</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($allData as $item)  
                                    <tr>
                                        <td>
                                            @php
                                                $firstItem = App\Models\OrderItem::where('order_id',$item->id)->first();
                                            @endphp
                                            {{ $firstItem->product->client->name ?? 'N/A' }}
                                        </td> 
                                        <td>{{ $item->name }}</td>
                                        <td>
                                            @php
                                                $orderItems = App\Models\OrderItem::with('product')->where('order_id',$item->id)->get();
                                            @endphp
                                            @foreach($orderItems as $oi)
                                                {{ $oi->qty }}x {{ $oi->product->name }}<br>
                                            @endforeach
                                        </td>
                                        <td>{{ $item->instructions }}</td>
                                        <td>{{ $item->street_address }}, {{ $item->area }}</td>
                                        <td class="driver-name">{{ $item->driver->name ?? 'Not Assigned' }}</td>
                                        <td><span class="badge bg-primary">{{ $item->status }}</span></td>                
                                        <td>
                                            <a href="{{ route('admin.order.details',$item->id) }}" class="btn btn-info waves-effect waves-light" title="View Details"> 
                                                <i class="fas fa-eye"></i> 
                                            </a>
                                            <button type="button" class="btn btn-primary waves-effect waves-light assign-driver-btn" data-order-id="{{ $item->id }}" data-order-name="{{ $item->name }}" title="Assign Driver" data-bs-toggle="modal" data-bs-target="#assignDriverModal">
                                                <i class="fas fa-user-tie"></i>
                                            </button>
                                            @if ($item->status != 'deactivated' && $item->status != 'deliverd')
                                                <a href="{{ route('mark_as_delivered',$item->id) }}"  class="btn btn-danger waves-effect waves-light" id="markDelivered" title="Mark as Delivered" onclick="return confirm('Are you sure you want to mark this order as delivered?')">
                                                    <i class="fas fa-truck" style="color:black;"></i>
                                                </a>
                                            @endif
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

<!-- Assign Driver Modal -->
<div class="modal fade" id="assignDriverModal" tabindex="-1" role="dialog" aria-labelledby="assignDriverModalLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="assignDriverModalLabel">Assign Driver to Order</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form id="assignDriverForm" method="POST" action="{{ route('assign.driver', 0) }}" onsubmit="return setFormAction();">
                @csrf
                <div class="modal-body">
                    <div class="form-group mb-3">
                        <label for="orderDisplay" class="form-label">Order ID:</label>
                        <input type="text" class="form-control" id="orderDisplay" disabled>
                    </div>
                    <input type="hidden" id="selectedOrderId" name="selected_order_id" value="">
                    <div class="form-group mb-3">
                        <label for="driverSelect" class="form-label">Select Driver:</label>
                        <select class="form-control" id="driverSelect" name="driver_id" required>
                            <option value="">-- Choose a Driver --</option>
                            @if($drivers->count() > 0)
                                @foreach($drivers as $driver)
                                    <option value="{{ $driver->id }}">{{ $driver->name }} - {{ $driver->phone }}</option>
                                @endforeach
                            @else
                                <option value="" disabled>No active drivers available</option>
                            @endif
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary">Assign Driver</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Handle search functionality
document.getElementById('orderSearch').addEventListener('keyup', function() {
    const searchValue = this.value.toLowerCase();
    const tableRows = document.querySelectorAll('#datatable tbody tr');
    
    tableRows.forEach(row => {
        const orderName = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
        const driverName = row.querySelector('td:nth-child(6)').textContent.toLowerCase();
        const restaurant = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
        
        const matches = orderName.includes(searchValue) || 
                       driverName.includes(searchValue) || 
                       restaurant.includes(searchValue);
        
        row.style.display = matches ? '' : 'none';
    });
});

// Store order ID when button is clicked
document.querySelectorAll('.assign-driver-btn').forEach(button => {
    button.addEventListener('click', function() {
        const orderId = this.getAttribute('data-order-id');
        const orderName = this.getAttribute('data-order-name');
        
        document.getElementById('orderDisplay').value = 'Order #' + orderId + ' - ' + orderName;
        document.getElementById('selectedOrderId').value = orderId;
        document.getElementById('driverSelect').value = '';
    });
});

// Set form action when submitting
function setFormAction() {
    const orderId = document.getElementById('selectedOrderId').value;
    
    if (!orderId) {
        alert('Please select an order');
        return false;
    }
    
    const form = document.getElementById('assignDriverForm');
    form.action = '/admin/assign/driver/' + orderId;
    return true;
}
</script>

@endsection