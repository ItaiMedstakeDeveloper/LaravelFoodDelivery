@extends('client.client_dashboard')
@section('client')

<div class="page-content">
    <div class="container-fluid">

        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Client All Orders</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0"></ol>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">

                        <table id="datatable" class="table table-bordered dt-responsive nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Sl</th>
                                    <th>Date</th>
                                    <th>Invoice</th>
                                    <th>Amount</th>
                                    <th>Payment</th> 
                                    <th>Status</th>
                                    <th>Action </th> 
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($orderItemGroupData as $key => $orderitem)
                                    @php
                                        // Get the first item from the grouped data to access order details
                                        $firstItem = $orderitem->first();
                                        $order = $firstItem->order;
                                    @endphp  
                                    <tr>
                                        <td>{{ $key + 1 }}</td>
                                        <td>{{ $order->order_date }}</td>
                                        <td>{{ $order->invoice_no }}</td>
                                        <td>${{ $order->amount }}</td>
                                        <td>{{ $order->payment_method }}</td>
                                        <td>
                                            @if ($order->status == 'Pending')
                                                <span class="badge bg-info">Pending</span>
                                            @elseif ($order->status == 'active')
                                                <span class="badge bg-primary">Active</span>
                                            @elseif ($order->status == 'processing')
                                                <span class="badge bg-warning">Processing</span>
                                            @elseif ($order->status == 'deliverd')
                                                <span class="badge bg-success">Delivered</span>
                                            @elseif ($order->status == 'rejected')
                                                <span class="badge bg-danger">Rejected</span>
                                            @endif
                                        </td>                
                                        <td>
                                            <a href="{{ route('client.order.details', $order->id) }}" class="btn btn-info waves-effect waves-light" title="View Details"> 
                                                 <i class="fas fa-eye"></i> 
                                             </a> 
                                             @if ($order->status == 'Pending')
                                                 <a href="{{ route('client.order.accept', $order->id) }}" class="btn btn-success waves-effect waves-light" title="Accept Order">
                                                     <i class="fas fa-check"></i>
                                                 </a>
                                                 <a href="{{ route('client.order.reject', $order->id) }}" class="btn btn-danger waves-effect waves-light" title="Reject Order">
                                                     <i class="fas fa-times"></i>
                                                 </a>
                                             @endif
                                         </td> 
                                    </tr>
                                @endforeach    
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> </div> </div> </div>

@endsection