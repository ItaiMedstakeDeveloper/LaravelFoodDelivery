@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Total Number Of Restaurants <span class="badge rounded-pill bg-dark">&nbsp;&nbsp;{{ count($client) }}</span></h4>
                    <div class="page-title-right">
                        <a href="{{ route('add.restaurant') }}" class="btn btn-primary waves-effect waves-light">Add Restaurant</a>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body restaurants-datatable-wrapper">
                        <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
                            <thead>
                                <tr>
                                    <th>Name</th>
                                    <th>Phone</th>  
                                    <th>Description</th>
                                    <th>Menu Items</th>                
                                    <th>Status</th> 
                                    <th>Action </th>
                                   
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($client as $key => $item)  
                                    <tr>
                                        <td>{{ $item->name }}</td>
                                        <td>{{ $item->phone }}</td>
                                         <td>{{ $item->description }}</td>
                                        <td>
                                            <span class="badge bg-primary">{{ $item->menus->count() }} Menus</span>
                                        </td>  
                                        <td> 
                                            @if ($item->status == 1)
                                                <span class="text-success"><b>Active</b></span>
                                            @else
                                                <span class="text-danger"><b>InActive</b></span>
                                            @endif
                                        </td>
                                        <td> 
                                            <input data-id="{{ $item->id }}" class="toggle-class" type="checkbox" data-onstyle="success" data-offstyle="danger" data-toggle="toggle" data-on="Active" data-off="Inactive" {{ $item->status ? 'checked' : '' }}>
                                            
                                            <a href="{{ route('admin.restaurant.menus', $item->id) }}" class="btn btn-warning sm" title="Manage Menus"><i class="fas fa-list"></i></a>
                                    
                                    </tr>
                                @endforeach    
                            </tbody>
                        </table>
                    </div>
                </div>
            </div> <!-- end col -->
        </div> <!-- end row --> 
    </div> <!-- container-fluid -->
</div>

<style>
    .restaurants-datatable-wrapper div.dataTables_wrapper > .row:first-child > div:last-child {
        flex: 0 0 100%;
        max-width: 100%;
        margin-bottom: 1rem;
    }
    .restaurants-datatable-wrapper div.dataTables_wrapper div.dataTables_filter {
        text-align: left;
        width: 100%;
        float: none;
    }
    .restaurants-datatable-wrapper div.dataTables_wrapper div.dataTables_filter label {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        width: 100%;
        margin: 0;
    }
    .restaurants-datatable-wrapper div.dataTables_wrapper div.dataTables_filter input {
        flex: 1;
        width: 100% !important;
        margin: 0;
    }
</style>

{{-- All scripts and styles are moved to the bottom of the section for better page load performance --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script type="text/javascript">
    $(function() {
      $('.toggle-class').change(function() {
          var status = $(this).prop('checked') == true ? 1 : 0; 
          var client_id = $(this).data('id'); 
           
          $.ajax({
              type: "GET",
              dataType: "json",
              // The URL is changed to /clientchangeStatus to match a shared route,
              // which should be defined in a route group accessible to both admins and clients.
              url: '/admin/clientchangeStatus',
              data: {'status': status, 'client_id': client_id},
              success: function(data){
                // console.log(data.success)
  
                const Toast = Swal.mixin({
                    toast: true,
                    position: 'top-end',
                    icon: 'success', 
                    showConfirmButton: false,
                    timer: 3000 
                })
                if ($.isEmptyObject(data.error)) {
                      
                    Toast.fire({
                        type: 'success',
                        title: data.success, 
                    })
  
                } else {
                 
                    Toast.fire({
                        type: 'error',
                        title: data.error, 
                    })
                }
              }
          });
      })
    })
</script>
@endsection
