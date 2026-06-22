@extends('admin.admin_dashboard')
@section('admin')

<div class="page-content">
    <div class="container-fluid">
        <div class="row mb-4">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center">
                    <h4 class="card-title mb-0">Total Number Of Drivers<span class="badge rounded-pill bg-dark" id="driverCount">{{ count($drivers) }}</span></h4>
                    <a href="{{ route('add.driver') }}" class="btn btn-primary waves-effect waves-light">Add Driver</a>
                </div>
            </div>
        </div>
        <div class="row mb-4">
            <div class="col-md-12">
                <input type="text" id="driverSearch" class="form-control" placeholder="Search biker by name" autocomplete="off">
            </div>
        </div>

        <div class="row" id="driverCardsRow">
            @forelse($drivers as $item)
            @php
                $phone = $item->phone_number ?? $item->phone ?? '';
                $phoneDigits = preg_replace('/[^0-9]/', '', $phone);
                $searchText = strtolower(implode(' ', array_filter([
                    $item->name,
                    $phone,
                    $phoneDigits,
                    $item->licence_number,
                    $item->vehicle_type,
                    $item->status,
                    (string) $item->id,
                ])));
            @endphp
            <div class="col-xl-3 col-md-6 col-sm-12 mb-4 driver-card" data-search="{{ $searchText }}">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="mb-3">
                            <img src="{{ asset('upload/admin_images/sport.png') }}" alt="Driver" class="img-fluid" style="max-height: 80px; width: auto;">
                        </div>

                        <h5 class="card-title mb-2">{{ $item->name }}</h5>

                        <div class="mb-3 text-muted">
                            <p class="mb-2"><i class="fas fa-phone me-2"></i>{{ $phone ?: '—' }}</p>
                            <p class="mb-2"><i class="fas fa-id-card me-2"></i>{{ $item->licence_number ?? '—' }}</p>
                            <p class="mb-2"><i class="fas fa-car me-2"></i>{{ $item->vehicle_type ?? ($item->vehicle ?? '—') }}</p>
                            <p class="mb-2">
                                <span class="badge bg-{{ $item->status === 'active' ? 'success' : 'danger' }}-subtle text-{{ $item->status === 'active' ? 'success' : 'danger' }} text-uppercase">
                                    {{ $item->status ?? 'unknown' }}
                                </span>
                            </p>
                            <p class="mb-2"><i class="fas fa-route me-2"></i>Completed Trips: <strong>{{ $item->completed_trips ?? 0 }}</strong></p>
                            <hr>
                            <p class="mb-2">Created At {{ $item->created_at }}</p>
                        </div>
                        <div class="d-flex gap-2 justify-content-center">
                            <a href="{{ route('edit.driver', $item->id) }}" class="btn btn-info btn-sm" title="Edit">
                                <i class="fas fa-edit"></i>
                            </a>
                            <a href="{{ route('delete.driver', $item->id) }}" class="btn btn-danger btn-sm" title="Delete" id="delete">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                            <a href="{{ route('driver.toggle.status', $item->id) }}" class="btn btn-{{ $item->status === 'active' ? 'warning' : 'success' }} btn-sm" title="{{ $item->status === 'active' ? 'Suspend' : 'Activate' }}">
                                <i class="fas fa-{{ $item->status === 'active' ? 'pause' : 'play' }}"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12" id="noDriversInitial">
                <div class="alert alert-info" role="alert">
                    <i class="fas fa-info-circle me-2"></i>No drivers found. <a href="{{ route('add.driver') }}">Add a driver</a>
                </div>
            </div>
            @endforelse
        </div>

        <div class="row d-none" id="noDriverSearchResults">
            <div class="col-12">
                <div class="alert alert-warning mb-0" role="alert">
                    <i class="fas fa-search me-2"></i>No drivers match your search.
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
(function () {
    var input = document.getElementById('driverSearch');
    if (!input) return;

    var cards = document.querySelectorAll('.driver-card');
    var noResults = document.getElementById('noDriverSearchResults');
    var countBadge = document.getElementById('driverCount');

    function normalizeDigits(value) {
        return (value || '').replace(/\D/g, '');
    }

    function cardMatches(card, query, queryDigits) {
        var haystack = card.getAttribute('data-search') || '';

        if (!query && !queryDigits) {
            return true;
        }

        var terms = query.split(/\s+/).filter(Boolean);
        var textMatch = terms.length === 0 || terms.every(function (term) {
            return haystack.indexOf(term) !== -1;
        });

        if (!textMatch) {
            return false;
        }

        if (queryDigits) {
            return haystack.indexOf(queryDigits) !== -1;
        }

        return true;
    }

    function filterDrivers() {
        var query = input.value.toLowerCase().trim();
        var queryDigits = normalizeDigits(query);
        var visible = 0;

        cards.forEach(function (card) {
            var show = cardMatches(card, query, queryDigits);
            card.style.display = show ? '' : 'none';
            if (show) visible++;
        });

        if (countBadge) {
            countBadge.textContent = query ? visible : cards.length;
        }

        if (noResults) {
            noResults.classList.toggle('d-none', visible > 0 || cards.length === 0 || !query);
        }
    }

    input.addEventListener('input', filterDrivers);
    input.addEventListener('keyup', filterDrivers);
})();
</script>
@endpush
