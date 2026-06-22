@extends('admin.admin_dashboard')
@section('admin') 

<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Delivered Orders</h4>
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
                                <input type="text" id="driverSearch" class="form-control" placeholder="Search by Driver Name...">
                            </div>
                        </div>

                        <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Date</th>
                                    <th>Invoice</th>
                                    <th>Amount</th>
                                    <th>Payment</th>
                                    <th>Restaurant</th>
                                    <th>Driver Who Delivered</th>
                                    <th>Status</th>
                                    <th>Action </th> 
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($allData as $key=> $item)  
                                    <tr>
                                        <td>{{ $key+1 }}</td>
                                        <td>{{ $item->order_date }}</td>
                                        <td>{{ $item->invoice_no }}</td>
                                        <td>{{ $item->amount }}</td>
                                        <td>{{ $item->payment_method }}</td>
                                        <td>
                                            @php
                                                $orderItem = App\Models\OrderItem::where('order_id',$item->id)->first();
                                            @endphp
                                            {{ $orderItem->product->client->name ?? 'N/A' }}
                                        </td>
                                        <td class="driver-name">{{ $item->driver->name ?? 'Not Assigned' }}</td>
                                        <td><span class="badge bg-primary">{{ $item->status }}</span></td>                
                                        <td>
                                            <a href="{{ route('admin.order.details',$item->id) }}" class="btn btn-info waves-effect waves-light"> 
                                                <i class="fas fa-eye"></i> 
                                            </a>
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

<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script>
$(document).ready(function(){
    $("#driverSearch").on("keyup", function() {
        var value = $(this).val().toLowerCase();
        $("#datatable tbody tr").filter(function() {
            var driverName = $(this).find(".driver-name").text().toLowerCase();
            $(this).toggle(driverName.indexOf(value) > -1)
        });
    });
});
</script>

@endsection