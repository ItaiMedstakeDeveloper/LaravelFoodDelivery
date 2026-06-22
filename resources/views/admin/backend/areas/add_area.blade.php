@extends('admin.admin_dashboard')
@section('admin')
<script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

<div class="page-content">
    <div class="container-fluid">

        <!-- ========================================================= -->
        <!-- Start Page Header -->
        <!-- ========================================================= -->
        <div class="row">
            <div class="col-12">
                <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                    <h4 class="mb-sm-0 font-size-18">Add Area</h4>
                    <div class="page-title-right">
                        <ol class="breadcrumb m-0">
                            <li class="breadcrumb-item"><a href="javascript: void(0);">Dashboard</a></li>
                            <li class="breadcrumb-item active">Add Area</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Page Header -->

        @if ($errors->any())
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                <h4 class="alert-heading">Error!</h4>
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- ========================================================= -->
        <!-- Main Form Section -->
        <!-- ========================================================= -->
        <div class="row">
            <div class="col-xl-12 col-lg-12">
                <div class="card">
                    <div class="card-body p-4">
                        <form id="myForm" action="{{ route('area.store') }}" method="post" enctype="multipart/form-data">
                            @csrf        
                            <!-- Basic Area Information -->
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="name" class="form-label">Area Name <span class="text-danger">*</span></label>
                                        <input class="form-control @error('name') is-invalid @enderror" 
                                               type="text" name="name" id="name" value="{{ old('name') }}" required>
                                        @error('name')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group mb-3">
                                        <label for="is_active" class="form-label">Active</label>
                                        <div class="form-check form-check-inline">
                                            <input class="form-check-input" type="checkbox" name="is_active" 
                                                   id="is_active" value="1" {{ old('is_active') ? 'checked' : 'checked' }}>
                                            <label class="form-check-label" for="is_active">
                                                Enable this area
                                            </label>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-12">
                                    <div class="form-group mb-3">
                                        <label for="description" class="form-label">Description</label>
                                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                                  name="description" id="description" rows="3">{{ old('description') }}</textarea>
                                        @error('description')
                                            <span class="invalid-feedback">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <hr class="my-4">

                            <!-- Delivery Prices Section -->
                            <div class="row">
                                <div class="col-12">
                                    <h5 class="mb-3">Delivery Prices by Restaurant</h5>
                                    <div id="delivery-prices-container">
                                        <!-- Delivery price rows will be added here -->
                                    </div>
                                    <button type="button" class="btn btn-secondary mt-3" id="add-delivery-price">
                                        <i class="fas fa-plus"></i> Add Delivery Price
                                    </button>
                                </div>
                            </div>

                            {{-- Form submission button --}}
                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary waves-effect waves-light">Create Area</button>
                                <a href="{{ route('all.areas') }}" class="btn btn-secondary">Cancel</a>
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
        const restaurants = @json($restaurants);
        
        // Function to render delivery price row
        function renderDeliveryPriceRow(index, data = {}) {
            const row = `
                <div class="delivery-price-row card mb-3" data-index="${index}">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-4">
                                <label class="form-label">Restaurant <span class="text-danger">*</span></label>
                                <select name="delivery_prices[${index}][restaurant_id]" class="form-select restaurant-select" required>
                                    <option value="">-- Select Restaurant --</option>
                                    ${restaurants.map(r => `<option value="${r.id}" ${data.restaurant_id === r.id ? 'selected' : ''}>${r.name}</option>`).join('')}
                                </select>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Delivery Price <span class="text-danger">*</span></label>
                                <input type="number" name="delivery_prices[${index}][delivery_price]" class="form-control" 
                                       step="0.01" min="0" value="${data.delivery_price || ''}" required>
                            </div>

                            <div class="col-md-3">
                                <label class="form-label">Est. Delivery Time (mins)</label>
                                <input type="number" name="delivery_prices[${index}][estimated_delivery_time]" class="form-control" 
                                       min="0" value="${data.estimated_delivery_time || ''}">
                            </div>

                            <div class="col-md-2">
                                <label class="form-label d-block">Active</label>
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" name="delivery_prices[${index}][is_active]" 
                                           value="1" ${data.is_active !== false ? 'checked' : ''} id="active_${index}">
                                </div>
                            </div>
                        </div>

                        <div class="row mt-2">
                            <div class="col-12">
                                <button type="button" class="btn btn-danger btn-sm remove-delivery-price">
                                    <i class="fas fa-trash"></i> Remove
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            return row;
        }

        // Add delivery price row
        let priceIndex = 0;
        $('#add-delivery-price').click(function() {
            $('#delivery-prices-container').append(renderDeliveryPriceRow(priceIndex++));
        });

        // Remove delivery price row
        $(document).on('click', '.remove-delivery-price', function() {
            $(this).closest('.delivery-price-row').remove();
        });

        // Form validation
        $('#myForm').validate({
            rules: {
                name: {
                    required: true,
                },
                'delivery_prices[0][restaurant_id]': {
                    required: true,
                },
                'delivery_prices[0][delivery_price]': {
                    required: true,
                    number: true,
                    min: 0
                }
            },
            messages: {
                name: {
                    required: 'Please enter the area name',
                },
                'delivery_prices[0][restaurant_id]': {
                    required: 'Please select a restaurant',
                },
                'delivery_prices[0][delivery_price]': {
                    required: 'Please enter the delivery price',
                    number: 'Please enter a valid number',
                    min: 'Delivery price must be 0 or greater'
                }
            },
            errorElement: 'span',
            errorPlacement: function (error, element) {
                error.addClass('invalid-feedback');
                element.closest('div').append(error);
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
