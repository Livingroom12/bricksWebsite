@extends('layouts.panel')
@section('title', 'Admin Dashboard')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
@endpush

@section('content')
    <h3 class="mb-3">Dashboard</h3>
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat"><b>{{ $stats['drivers'] }}</b>Total drivers</div>
        </div>
        <div class="col-md-4">
            <div class="stat"><b>{{ $stats['total'] }}</b>Total chalan</div>
        </div>
        <div class="col-md-4">
            <div class="stat"><b>{{ $stats['today'] }}</b>Today's chalans</div>
        </div>
    </div>

    <form method="GET" class="row g-2 mb-3">
        <div class="col-md-3"><input type="date" name="date" value="{{ request('date') }}" class="form-control"></div>
        <div class="col-md-3">
            <select name="driver" class="form-select">
                <option value="">All drivers</option>
                @foreach ($drivers as $d)
                    <option value="{{ $d->id }}" @selected(request('driver') == $d->id)>{{ $d->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <select name="type" class="form-select">
                <option value="">All types</option>
                @foreach (\App\Models\Chalan::TYPES as $t)
                    <option @selected(request('type') === $t)>{{ $t }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3 d-flex gap-2"><button class="btn btn-brick">Filter</button><a
                href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Reset</a></div>
    </form>

    <div class="table-responsive">
        <table id="chalanTable" class="table table-striped align-middle bg-white w-100">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Date &amp; Time</th>
                    <th>Driver</th>
                    <th>Vehicle</th>
                    <th>Type</th>
                    <th>Photo</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($chalans as $c)
                    <tr>
                        <td>{{ $c->id }}</td>
                        {{-- data-order makes date sorting accurate --}}
                        <td data-order="{{ $c->created_at->timestamp }}">
                            {{ $c->created_at->format('d M Y') }}<br>
                            <small class="text-secondary">{{ $c->created_at->format('h:i A') }}</small>
                        </td>
                        <td>{{ $c->driver->name }}<br><small class="text-secondary">{{ $c->driver->phone }}</small></td>
                        <td>{{ $c->driver->vehicle_no }}</td>
                        <td><span class="badge text-bg-dark">{{ $c->type }}</span></td>
                        <td>
                            <a href="{{ asset($c->photo) }}" target="_blank" rel="noopener noreferrer">
                                <img class="thumb" src="{{ asset($c->photo) }}" alt="Chalan Photo" loading="lazy">
                            </a>
                        </td>
                        <td>
                            <form method="POST" action="{{ route('admin.chalans.destroy', $c) }}"
                                onsubmit="return confirm('Chalan delete karvu che?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(function() {
            $('#chalanTable').DataTable({
                pageLength: 10,
                lengthMenu: [
                    [10, 25, 50, 100],
                    [10, 25, 50, 100]
                ],
                order: [
                    [0, 'desc']
                ], // newest first
                columnDefs: [{
                        orderable: false,
                        searchable: false,
                        targets: [5, 6]
                    } // Photo & Action
                ],
                language: {
                    search: 'Search:',
                    lengthMenu: 'Show _MENU_ entries',
                    info: 'Showing _START_ to _END_ of _TOTAL_ chalans',
                    emptyTable: 'No chalans found.',
                    zeroRecords: 'No matching chalans found.'
                }
            });
        });
    </script>
@endpush
