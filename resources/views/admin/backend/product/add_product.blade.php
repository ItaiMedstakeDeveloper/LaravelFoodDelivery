@extends('admin.admin_dashboard')
@section('admin')
{{-- Import jQuery for form validation and image preview --}}
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="page-content">
    <div class="container-fluid">

        <!-- ========================================================= -->
        <!-- Start Page Header -->
        <!-- ========================================================= -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Add Food</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                            <li class="breadcrumb-item active">Add Product</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Page Header -->

        <!-- ========================================================= -->
        <!-- Main Form Section -->
        <!-- ========================================================= -->
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-body p-4">
                        <form id="myForm" action="{{ route('admin.product.store') }}" method="post" enctype="multipart/form-data">
                            @csrf

                             <div class="row">
                                 <div class="col-xl-4 col-md-6">
                                      <div class="form-floating mb-3">
                                          <select name="client_id" class="form-select" id="client_id">
                                              <option value="">Select Restaurant</option>
                                              @foreach ($client as $clie)
                                                  <option value="{{ $clie->id }}">{{ $clie->name }}</option>
                                              @endforeach
                                          </select>
                                          <label for="client_id" class="form-label">Restaurant</label>
                                      </div>
                                  </div>

                                  {{-- Text inputs for product details --}}
                                  <div class="col-xl-12 col-md-12">
                                      <div class="form-floating mb-3">
                                          <input class="form-control" type="text" name="name" id="name" placeholder=" ">
                                          <label for="name" class="form-label">Food Name</label>
                                      </div>
                                  </div>
                                  <div class="col-xl-6 col-md-6">
                                      <div class="form-floating mb-3">
                                          <input class="form-control" type="text" name="price" id="price" placeholder=" ">
                                          <label for="price" class="form-label">Price</label>
                                      </div>
                                  </div>
                                <!-- Stock removed: restaurants manage their own stock -->
                                  <div class="col-xl-12 col-md-12">
                                      <div class="form-floating mb-3">
                                          <textarea name="description" class="form-control" id="description" rows="3" placeholder=" "></textarea>
                                          <label for="description" class="form-label">Description</label>
                                      </div>
                                  </div>
                                  
                                  <div class="col-xl-6 col-md-6">
                                      <div class="form-group mb-3">
                                          <label for="image" class="form-label">Food Image</label>
                                          <input class="form-control" name="image" type="file" id="image">
                                      </div>
                                      <div class="mt-2">
                                          <img id="showImage" src="{{ url('upload/no_image.jpg') }}" alt="No Image" class="p-1 bg-primary" width="110">
                                      </div>
                                  </div>

                                {{-- Form submission button --}}
                                <div class="mt-4">
                                    <button type="submit" class="btn btn-primary waves-effect waves-light">Add Food</button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div> <!-- container-fluid -->
</div>

<!-- ========================================================= -->
<!-- Custom Javascript -->
<!-- ========================================================= -->
<script type="text/javascript">
    $(document).ready(function(){
        // Image preview script
        $('#image').change(function(e){
            var reader = new FileReader();
            reader.onload = function(e){
                $('#showImage').attr('src', e.target.result);
            }
            reader.readAsDataURL(e.target.files['0']);
        });

        // Form validation script
        $('#myForm').validate({
            rules: {
                name: {
                    required: true,
                },
                client_id: {
                    required: true,
                },
                price: {
                    required: true,
                    number: true
                },
                discount_price: {
                    number: true,
                    lessThanPrice: true
                }
            },
            messages: {
                name: {
                    required: 'Please Enter Product Name',
                },
                client_id: {
                    required: 'Please Select a Restaurant',
                },
                price: {
                    required: 'Please Enter Regular Price',
                    number: 'Please Enter a valid number'
                },
                discount_price: {
                    number: 'Please Enter a valid number'
                }
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('.form-group').append(error);
            },
            highlight: function(element, errorClass, validClass){
                $(element).addClass('is-invalid');
            },
            unhighlight: function(element, errorClass, validClass){
                $(element).removeClass('is-invalid');
            },
        });
    });
</script>

@endsection
