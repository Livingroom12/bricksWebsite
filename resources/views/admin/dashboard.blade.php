@extends('layouts.panel')
@section('title', 'Admin Dashboard')
@section('content')
<h3 class="mb-3">Dashboard</h3>
<div class="row g-3 mb-4">
  <div class="col-md-4"><div class="stat"><b>{{ $stats['drivers'] }}</b>Total drivers</div></div>
  <div class="col-md-4"><div class="stat"><b>{{ $stats['total'] }}</b>Total chalan</div></div>
  <div class="col-md-4"><div class="stat"><b>{{ $stats['today'] }}</b>Today's chalans</div></div>
</div>

<form method="GET" class="row g-2 mb-3">
  <div class="col-md-3"><input type="date" name="date" value="{{ request('date') }}" class="form-control"></div>
  <div class="col-md-3">
    <select name="driver" class="form-select"><option value="">All drivers</option>
      @foreach($drivers as $d)<option value="{{ $d->id }}" @selected(request('driver') == $d->id)>{{ $d->name }}</option>@endforeach
    </select></div>
  <div class="col-md-3">
    <select name="type" class="form-select"><option value="">All types</option>
      @foreach(\App\Models\Chalan::TYPES as $t)<option @selected(request('type') === $t)>{{ $t }}</option>@endforeach
    </select></div>
  <div class="col-md-3 d-flex gap-2"><button class="btn btn-brick">Filter</button><a href="{{ route('admin.dashboard') }}" class="btn btn-outline-secondary">Reset</a></div>
</form>

<div class="table-responsive"><table class="table align-middle bg-white">
  <thead><tr><th>#</th><th>Date &amp; Time</th><th>Driver</th><th>Vehicle</th><th>Type</th><th>Note</th><th>Photo</th><th></th></tr></thead>
  <tbody>
  @forelse($chalans as $c)
    <tr>
      <td>{{ $c->id }}</td>
      <td>{{ $c->created_at->format('d M Y') }}<br><small class="text-secondary">{{ $c->created_at->format('h:i A') }}</small></td>
      <td>{{ $c->driver->name }}<br><small class="text-secondary">{{ $c->driver->phone }}</small></td>
      <td>{{ $c->driver->vehicle_no }}</td>
      <td><span class="badge text-bg-dark">{{ $c->type }}</span></td>
      <td>{{ $c->note }}</td>
      <td><a href="{{ asset('storage/'.$c->photo) }}" target="_blank"><img class="thumb" src="{{ asset('storage/'.$c->photo) }}"></a></td>
      <td><form method="POST" action="{{ route('admin.chalans.destroy', $c) }}" onsubmit="return confirm('Chalan delete karvu che?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form></td>
    </tr>
  @empty
    <tr><td colspan="8" class="text-center text-secondary py-4">No chalans found.</td></tr>
  @endforelse
  </tbody></table></div>
{{ $chalans->links('pagination::bootstrap-5') }}
@endsection
