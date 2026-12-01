@extends('layouts.panel')
@section('title', 'Driver')

@section('content')
<style>
  /* Work-type choices: big tap targets, selected state is obvious */
  .choice-grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(120px, 1fr)); gap: .5rem; }
  .choice-grid input { position: absolute; opacity: 0; pointer-events: none; }
  .choice-grid label {
    display: flex; align-items: center; justify-content: center; text-align: center;
    min-height: 42px; padding: .35rem .6rem; font-size: .95rem; margin: 0;
    border: 1.5px solid var(--bs-border-color); border-radius: .5rem;
    background: var(--bs-body-bg); cursor: pointer; font-weight: 500;
  }
  .choice-grid input:checked + label {
    border-color: var(--bs-body-color); background: var(--bs-secondary-bg);
    box-shadow: inset 0 0 0 1px var(--bs-body-color);
  }
  .choice-grid input:focus-visible + label { outline: 2px solid var(--bs-primary); outline-offset: 2px; }

  /* Photo picker + preview */
  .photo-preview {
    display: none; width: 100%; max-height: 160px; object-fit: cover;
    border-radius: .5rem; border: 1px solid var(--bs-border-color);
  }
  .photo-preview.is-visible { display: block; }

  /* Chalan thumbnails */
  .chalan-thumb { width: 48px; height: 48px; object-fit: cover; border-radius: .5rem; border: 1px solid var(--bs-border-color); }

  .chalan-item { display: flex; align-items: center; gap: .875rem; padding: .875rem 1rem; }
  .chalan-item + .chalan-item { border-top: 1px solid var(--bs-border-color); }

  @media (min-width: 992px) {
    .upload-card { position: sticky; top: 1rem; }
  }
</style>

<div class="mb-3">
  <h2 class="h4 mb-1">Chalan</h2>
  <p class="text-secondary mb-0">Upload a photo of your chalan and pick the type of work.</p>
</div>

<div class="row g-4">

  {{-- Upload form --}}
  <div class="col-lg-5">
    <div class="card shadow-sm border-0 upload-card">
      <div class="card-body p-3">
        <h3 class="h6 fw-semibold mb-3">Upload chalan</h3>

        <form method="POST" action="{{ route('driver.chalan.store') }}" enctype="multipart/form-data" id="chalanForm">
          @csrf

          <div class="mb-3">
            <label for="photo" class="form-label fw-semibold">Chalan photo</label>
            <input id="photo" type="file" name="photo" accept="image/*" capture="environment"
                   class="form-control @error('photo') is-invalid @enderror" required>
            @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
            <img id="photoPreview" class="photo-preview mt-2" alt="Selected chalan photo preview">
          </div>

          <fieldset class="mb-3 type-radio">
            <legend class="form-label fw-semibold fs-6">Type of work</legend>
            <div class="choice-grid">
              @foreach (\App\Models\Chalan::TYPES as $t)
                <div class="position-relative">
                  <input type="radio" name="type" id="type-{{ $loop->index }}" value="{{ $t }}"
                         {{ old('type') === $t ? 'checked' : '' }} required>
                  <label for="type-{{ $loop->index }}">{{ $t }}</label>
                </div>
              @endforeach
            </div>
            @error('type')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
          </fieldset>

          <div class="mb-3">
            <label for="note" class="form-label fw-semibold">Note <span class="text-secondary fw-normal">(optional)</span></label>
            <input id="note" type="text" name="note" value="{{ old('note') }}"
                   class="form-control @error('note') is-invalid @enderror" maxlength="255">
            @error('note')<div class="invalid-feedback">{{ $message }}</div>@enderror
          </div>

          <button type="submit" class="btn btn-brick w-100" id="submitBtn">Submit chalan</button>
        </form>
      </div>
    </div>
  </div>

  {{-- My chalans --}}
  <div class="col-lg-7">
    <div class="card shadow-sm border-0">
      <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
        <h3 class="h6 fw-semibold mb-0">My recent chalans</h3>
      </div>

      <div class="card-body px-0 pb-2">
        @if ($chalans->isEmpty())
          <div class="text-center py-5 px-4">
            <p class="fw-semibold mb-1">No chalans yet</p>
            <p class="text-secondary mb-0">Your uploaded chalans will appear here.</p>
          </div>
        @else
          {{-- Phones: stacked list --}}
          <div class="d-md-none">
            @foreach ($chalans as $c)
              <div class="chalan-item">
                <a href="{{ asset('storage/'.$c->photo) }}" target="_blank" rel="noopener">
                  <img class="chalan-thumb" src="{{ asset('storage/'.$c->photo) }}" alt="Chalan photo" loading="lazy">
                </a>
                <div class="lh-sm">
                  <div class="fw-semibold">{{ $c->type }}</div>
                  <small class="text-secondary">{{ $c->created_at->format('d M Y, h:i A') }}</small>
                </div>
              </div>
            @endforeach
          </div>

          {{-- Tablets and up: table --}}
          <div class="table-responsive d-none d-md-block">
            <table class="table table-hover align-middle mb-0">
              <thead>
                <tr>
                  <th class="ps-4">Date</th>
                  <th>Type</th>
                  <th class="pe-4">Photo</th>
                </tr>
              </thead>
              <tbody>
                @foreach ($chalans as $c)
                  <tr>
                    <td class="ps-4">{{ $c->created_at->format('d M Y, h:i A') }}</td>
                    <td>{{ $c->type }}</td>
                    <td class="pe-4">
                      <a href="{{ asset('storage/'.$c->photo) }}" target="_blank" rel="noopener">
                        <img class="chalan-thumb" src="{{ asset('storage/'.$c->photo) }}" alt="Chalan photo" loading="lazy">
                      </a>
                    </td>
                  </tr>
                @endforeach
              </tbody>
            </table>
          </div>
        @endif
      </div>
    </div>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var photo = document.getElementById('photo');
    var preview = document.getElementById('photoPreview');
    var form = document.getElementById('chalanForm');
    var btn = document.getElementById('submitBtn');

    // Preview the selected photo
    if (photo && preview) {
      photo.addEventListener('change', function () {
        var file = photo.files && photo.files[0];
        if (!file) { preview.classList.remove('is-visible'); return; }
        preview.src = URL.createObjectURL(file);
        preview.classList.add('is-visible');
      });
    }

    // Prevent double uploads on slow connections
    if (form && btn) {
      form.addEventListener('submit', function () {
        if (!form.checkValidity()) return;
        btn.disabled = true;
        btn.textContent = 'Uploading…';
      });
    }
  });
</script>
@endsection
