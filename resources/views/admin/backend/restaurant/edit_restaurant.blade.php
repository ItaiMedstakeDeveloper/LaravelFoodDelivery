@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <h4 class="card-title">Edit Restaurant</h4>
                        <form method="post" action="{{ route('update.restaurant') }}">
                            @csrf
                            <input type="hidden" name="id" value="{{ $restaurant->id }}">
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Restaurant Name</label>
                                <div class="col-sm-10">
                                    <input name="name" class="form-control" type="text" value="{{ $restaurant->name }}" required>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Phone Number</label>
                                <div class="col-sm-10">
                                    <input name="phone" class="form-control" type="text" value="{{ $restaurant->phone }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Address</label>
                                <div class="col-sm-10">
                                    <input name="address" class="form-control" type="text" value="{{ $restaurant->address }}">
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Description</label>
                                <div class="col-sm-10">
                                    <textarea name="description" class="form-control" rows="3">{{ $restaurant->description }}</textarea>
                                </div>
                            </div>
                            <div class="row mb-3">
                                <label class="col-sm-2 col-form-label">Opening Hours</label>
                                <div class="col-sm-10">
                                    @php
                                        $days = [
                                            'monday' => 'Monday',
                                            'tuesday' => 'Tuesday',
                                            'wednesday' => 'Wednesday',
                                            'thursday' => 'Thursday',
                                            'friday' => 'Friday',
                                        ];
                                        $hours = $restaurant->opening_hours ?? [];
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
                                                <input class="form-control form-control-sm time-input-{{ $key }}" type="time" name="opening_hours[{{ $key }}][opening_time]" value="{{ old('opening_hours.'.$key.'.opening_time', $dayData['opening_time'] ?? '') }}" {{ $isClosed ? 'disabled' : '' }}>
                                            </div>
                                            <div class="col-sm-1 col-1 text-center">
                                                <span class="text-muted">to</span>
                                            </div>
                                            <div class="col-sm-3 col-3">
                                                <input class="form-control form-control-sm time-input-{{ $key }}" type="time" name="opening_hours[{{ $key }}][closing_time]" value="{{ old('opening_hours.'.$key.'.closing_time', $dayData['closing_time'] ?? '') }}" {{ $isClosed ? 'disabled' : '' }}>
                                            </div>
                                            <div class="col-sm-2 col-1">
                                                <div class="form-check">
                                                    <input class="form-check-input closed-checkbox" type="checkbox" name="opening_hours[{{ $key }}][closed]" value="1" id="closed-{{ $key }}" data-day="{{ $key }}" {{ $isClosed ? 'checked' : '' }}>
                                                    <label class="form-check-label" for="closed-{{ $key }}">Closed</label>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                            <input type="submit" class="btn btn-info waves-effect waves-light" value="Update Restaurant">
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.closed-checkbox').forEach(function (checkbox) {
            checkbox.addEventListener('change', function () {
                var day = this.dataset.day;
                var opening = document.querySelector('.time-input-' + day + '[name="opening_hours[' + day + '][opening_time]"]');
                var closing = document.querySelector('.time-input-' + day + '[name="opening_hours[' + day + '][closing_time]"]');
                if (opening) opening.disabled = this.checked;
                if (closing) closing.disabled = this.checked;
            });
        });
    });
</script>
@endsection
