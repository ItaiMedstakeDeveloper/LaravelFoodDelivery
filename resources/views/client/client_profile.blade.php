@extends('client.client_dashboard')

@section('client')
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>

    <div class="page-content">
        <div class="container-fluid">

            <div class="row">
                <div class="col-12">
                    <div class="page-title-box d-sm-flex align-items-center justify-content-between">
                        <h4 class="mb-sm-0 font-size-18">Profile</h4>
                        <div class="page-title-right">
                            <ol class="breadcrumb m-0">
                                <li class="breadcrumb-item"><a href="javascript: void(0);">Contacts</a></li>
                                <li class="breadcrumb-item active">Profile</li>
                            </ol>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-xl-9 col-lg-8">
                    <div class="card">
                        <div class="card-body">
                            <div class="row">
                                <div class="col-sm order-2 order-sm-1">
                                    <div class="d-flex align-items-start mt-3 mt-sm-0">
                                        <div class="flex-shrink-0">
                                            <div class="avatar-xl me-3">
                                                <img src="{{ (!empty($profileData->photo)) ? url('upload/client_images/'.$profileData->photo) : url('upload/no_image.jpg') }}" alt="" class="img-fluid rounded-circle d-block">
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <div>
                                                <h5 class="font-size-16 mb-1">{{ $profileData->name }}</h5>
                                                <p class="text-muted font-size-13">{{ $profileData->email }}</p>
                                                <div class="d-flex flex-wrap align-items-start gap-2 gap-lg-3 text-muted font-size-13">
                                                    <div><i class="mdi mdi-circle-medium me-1 text-success align-middle"></i>{{ $profileData->phone }}</div>
                                                    <div><i class="mdi mdi-circle-medium me-1 text-success align-middle"></i>{{ $profileData->address }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <form action="{{ route('client.profile.store') }}" method="post" enctype="multipart/form-data">
                            @csrf
                            <div class="row">
                                <div class="col-lg-6">
                                    <div>
                                        <div class="mb-3">
                                            <label for="example-text-input" class="form-label">Name</label>
                                            <input class="form-control" type="text" name="name" value="{{ $profileData->name }}" id="example-text-input">
                                        </div>
                                        <div class="mb-3">
                                            <label for="example-text-input" class="form-label">Email</label>
                                            <input class="form-control" name="email" type="email" value="{{ $profileData->email }}" id="example-text-input">
                                        </div>
                                        <div class="mb-3">
                                            <label for="example-text-input" class="form-label">Phone</label>
                                            <input class="form-control" name="phone" type="text" value="{{ $profileData->phone }}" id="example-text-input">
                                        </div>
                                        <div class="mb-3">
                                            <label for="example-text-input" class="form-label">City</label>
                                            <select name="city_id" class="form-select">
                                                <option>Select</option>
                                                @foreach ($city as $cit)
                                                    <option value="{{ $cit->id }}" {{ $cit->id == $profileData->city_id ? 'selected' : '' }}>{{ $cit->city_name }}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="mb-3">
                                            <label for="basicpill-address-input" class="form-label">Restaurant Info</label>
                                            <textarea name="shop_info" id="basicpill-address-input" class="form-control" rows="2" placeholder="Enter your Address">{{ $profileData->shop_info }}</textarea>
                                        </div>
                                        <div class="mb-3">
                                            <label for="image" class="form-label">Cover Photo</label>
                                            <input class="form-control" name="cover_photo" type="file" id="image">
                                        </div>
                                        <img id="showCoverImage" src="{{ (!empty($profileData->cover_photo)) ? url('upload/client_images/'.$profileData->cover_photo) : url('upload/no_image.jpg') }}" alt="" class="p-1 bg-primary" width="210" height="100">
                                    </div>
                                </div>

                                <div class="col-lg-6">
                                    <div class="mt-3 mt-lg-0">
                                        <div class="mb-3">
                                            <label for="example-text-input" class="form-label">Address</label>
                                            <input class="form-control" name="address" type="text" value="{{ $profileData->address }}" id="example-text-input">
                                        </div>
                                        <div class="mb-4">
                                            <label class="form-label d-block font-size-15 mb-3">Opening Hours (Monday to Sunday)</label>
                                            @php
                                                $days = [
                                                    'monday' => 'Monday',
                                                    'tuesday' => 'Tuesday',
                                                    'wednesday' => 'Wednesday',
                                                    'thursday' => 'Thursday',
                                                    'friday' => 'Friday',
                                                    'saturday' => 'Saturday',
                                                    'sunday' => 'Sunday'
                                                ];
                                                $hours = $profileData->opening_hours ?? [];
                                            @endphp
                                            @foreach ($days as $key => $dayName)
                                                @php
                                                    $dayData = $hours[$key] ?? [];
                                                    $isClosed = !empty($dayData['closed']);
                                                @endphp
                                                <div class="row align-items-center mb-2">
                                                    <div class="col-sm-3 col-4">
                                                        <span class="fw-semibold">{{ $dayName }}</span>
                                                    </div>
                                                    <div class="col-sm-3 col-3">
                                                        <input class="form-control form-control-sm time-input-{{ $key }}" type="time" name="opening_hours[{{ $key }}][opening_time]" value="{{ $dayData['opening_time'] ?? '' }}" {{ $isClosed ? 'disabled' : '' }}>
                                                    </div>
                                                    <div class="col-sm-1 col-1 text-center">
                                                        <span class="text-muted">to</span>
                                                    </div>
                                                    <div class="col-sm-3 col-3">
                                                        <input class="form-control form-control-sm time-input-{{ $key }}" type="time" name="opening_hours[{{ $key }}][closing_time]" value="{{ $dayData['closing_time'] ?? '' }}" {{ $isClosed ? 'disabled' : '' }}>
                                                    </div>
                                                    <div class="col-sm-2 col-1">
                                                        <div class="form-check">
                                                            <input class="form-check-input closed-checkbox" type="checkbox" name="opening_hours[{{ $key }}][closed]" value="1" id="closed-{{ $key }}" {{ $isClosed ? 'checked' : '' }} data-day="{{ $key }}">
                                                            <label class="form-check-label" for="closed-{{ $key }}">Closed</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                        <div class="mb-3">
                                            <label for="profileImage" class="form-label">Profile Image</label>
                                            <input class="form-control" name="photo" type="file" id="profileImage">
                                        </div>
                                        <div class="mb-3">
                                            <img id="showProfileImage" src="{{ (!empty($profileData->photo)) ? url('upload/client_images/'.$profileData->photo) : url('upload/no_image.jpg') }}" alt="" class="rounded-circle p-1 bg-primary" width="110">
                                        </div>
                                        <div class="mt-4">
                                            <button type="submit" class="btn btn-primary waves-effect waves-light">Save Changes</button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
            </div> </div>

    <script type="text/javascript">
        $(document).ready(function(){
            // For Cover Photo
            $('#image').change(function(e){
                var reader = new FileReader();
                reader.onload = function(e){
                    $('#showCoverImage').attr('src', e.target.result);
                }
                reader.readAsDataURL(e.target.files['0']);
            });

            // For Profile Image
            $('#profileImage').change(function(e){
                var reader = new FileReader();
                reader.onload = function(e){
                    $('#showProfileImage').attr('src', e.target.result);
                }
                reader.readAsDataURL(e.target.files['0']);
            });
        });
    </script>
@endsection