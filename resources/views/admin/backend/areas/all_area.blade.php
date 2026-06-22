@extends('admin.admin_dashboard')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
<link href="https://gitcdn.github.io/bootstrap-toggle/2.2.2/css/bootstrap-toggle.min.css" rel="stylesheet">
<div class="page-content">
    <div class="container-fluid">

        <!-- start page title -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Number Of Areas <span class="badge rounded-pill bg-dark">{{$numberOfAreas }}</span></h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <a href="{{ route('area.add') }}" class="btn btn-primary waves-effect waves-light">Add Area</a>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- end page title -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                     
                    <div class="card-body">

        <table id="datatable" class="table table-bordered dt-responsive  nowrap w-100">
            <thead>
            <tr>
                <th>Name</th>
                <th>Description</th>
                <th>Created At</th>                
            </tr>
            </thead>
            <tbody>
           @foreach ($areas as $area)  
            <tr>
                <td>{{ $area->name }}</td>
                <td>{{ $area->description }}</td>    
                <td>
                    <a href="{{ route('area.edit', $area->id) }}" class="btn btn-info waves-effect waves-light"> <i class="fas fa-edit"></i> </a>
                    <form action="{{ route('area.delete', $area->id) }}" method="POST" style="display:inline-block;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger waves-effect waves-light" id="delete"><i class="fas fa-trash"></i></button>
                    </form>
                    <input data-id="{{$area->id}}" class="toggle-area-status" type="checkbox" data-onstyle="success" data-offstyle="danger" data-toggle="toggle" data-on="Active" data-off="Inactive" {{ $area->is_active ? 'checked' : '' }}>
                </td>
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


<script type="text/javascript">
    $(function() {
      $('.toggle-area-status').change(function() {
          var is_active = $(this).prop('checked') ? 1 : 0;
          var area_id = $(this).data('id');
          $.ajax({
              type: "POST",
              dataType: "json",
              url: "{{ route('area.toggle') }}",
              data: {
                  _token: '{{ csrf_token() }}',
                  area_id: area_id,
                  is_active: is_active
              },
              success: function(data){
                  const Toast = Swal.mixin({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        showConfirmButton: false,
                        timer: 3000
                  })
                  if (data.success) {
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