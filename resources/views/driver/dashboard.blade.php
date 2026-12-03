@extends('layouts.panel')
@section('title', 'Driver')

@section('content')
<style>
  /* ============ Page tokens ============ */
  .driver-page {
    --tap-min: 48px;
    --radius: .75rem;
    --thumb: 52px;
    --brick: #a03f27;
    --brick-dark: #85321e;
    padding-top: 1.75rem;
    padding-bottom: 3rem;
  }

  /* ============ Page heading ============ */
  .driver-page .page-head h2 { font-weight: 700; letter-spacing: -.01em; }
  .driver-page .page-head p  { font-size: .95rem; }

  /* ============ Cards ============ */
  .driver-page .card {
    border: 1px solid var(--bs-border-color-translucent);
    border-radius: var(--radius);
    box-shadow: 0 1px 2px rgba(0, 0, 0, .04), 0 4px 14px rgba(0, 0, 0, .04);
  }
  .driver-page .card-title-row {
    padding: 1.1rem 1.25rem .35rem;
  }
  .driver-page .card-title-row h3 { margin: 0; font-size: 1.05rem; font-weight: 700; }

  /* ============ Form ============ */
  .driver-page .form-label,
  .driver-page legend { font-weight: 600; font-size: .95rem; margin-bottom: .45rem; }

  .driver-page input[type="file"].form-control {
    min-height: var(--tap-min);
    padding: .6rem .75rem;
    border-radius: .6rem;
  }
  .driver-page input[type="file"].form-control::file-selector-button {
    margin-right: .75rem;
    padding: .45rem .9rem;
    border: 0;
    border-radius: .45rem;
    background: var(--bs-secondary-bg);
    color: var(--bs-body-color);
    font-weight: 500;
    cursor: pointer;
  }

  /* ============ Photo preview ============ */
  .photo-preview {
    display: none;
    width: 100%;
    max-height: 220px;
    object-fit: contain;            /* never crop the chalan */
    background: var(--bs-tertiary-bg);
    border: 1px solid var(--bs-border-color);
    border-radius: var(--radius);
  }
  .photo-preview.is-visible { display: block; }

  /* ============ Work-type choices ============ */
  .choice-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(120px, 1fr));
    gap: .6rem;
  }
  .choice-grid .choice { position: relative; }
  .choice-grid input {
    position: absolute;
    inset: 0;
    width: 100%;
    height: 100%;
    margin: 0;
    opacity: 0;
    cursor: pointer;
    z-index: 1;
  }
  .choice-grid label {
    display: flex;
    align-items: center;
    justify-content: center;
    text-align: center;
    min-height: var(--tap-min);
    margin: 0;
    padding: .4rem .75rem;
    font-size: .95rem;
    font-weight: 500;
    line-height: 1.2;
    color: var(--bs-body-color);
    background: var(--bs-body-bg);
    border: 1.5px solid var(--bs-border-color);
    border-radius: var(--radius);
    transition: border-color .15s, background-color .15s, box-shadow .15s;
    user-select: none;
    -webkit-tap-highlight-color: transparent;
  }
  .choice-grid input:hover + label { border-color: var(--bs-secondary-color); }
  .choice-grid input:checked + label {
    border-color: var(--brick);
    background: rgba(160, 63, 39, .08);
    box-shadow: inset 0 0 0 1px var(--brick);
    color: var(--brick);
    font-weight: 700;
  }
  .choice-grid input:focus-visible + label {
    outline: 2px solid var(--bs-primary);
    outline-offset: 2px;
  }

  /* ============ Submit button ============ */
  #submitBtn {
    min-height: var(--tap-min);
    font-weight: 600;
    font-size: 1rem;
    border-radius: .6rem;
  }
  #submitBtn:disabled { opacity: .7; cursor: progress; }

  /* ============ Chalan list ============ */
  .chalan-thumb {
    display: block;
    width: var(--thumb);
    height: var(--thumb);
    flex-shrink: 0;
    object-fit: cover;
    background: var(--bs-tertiary-bg);
    border: 1px solid var(--bs-border-color);
    border-radius: .5rem;
    transition: transform .15s;
  }
  a:hover > .chalan-thumb { transform: scale(1.05); }

  .chalan-item {
    display: flex;
    align-items: center;
    gap: .875rem;
    padding: .875rem 1.25rem;
  }
  .chalan-item + .chalan-item { border-top: 1px solid var(--bs-border-color); }
  .chalan-item .meta { min-width: 0; flex: 1; }

  .type-badge {
    display: inline-block;
    padding: .2rem .6rem;
    font-size: .8rem;
    font-weight: 600;
    border-radius: 999px;
    background: var(--bs-secondary-bg);
    color: var(--bs-body-color);
  }

  .driver-page .table > :not(caption) > * > * { padding: .8rem 1rem; }
  .driver-page .table thead th {
    font-size: .85rem;
    font-weight: 600;
    color: var(--bs-secondary-color);
    border-bottom-width: 1px;
    white-space: nowrap;
  }
  .driver-page .table td { vertical-align: middle; }


  /* ============ Data table ============ */
  .dt-toolbar {
    display: flex; flex-wrap: wrap; gap: .5rem;
    padding: .5rem 1.25rem .85rem;
  }
  .dt-toolbar .dt-search { flex: 1 1 180px; min-width: 0; }
  .dt-toolbar .form-control,
  .dt-toolbar .form-select { min-height: 42px; border-radius: .6rem; font-size: .95rem; }
  .dt-toolbar .dt-type { flex: 0 1 140px; }
  .dt-toolbar .dt-size { flex: 0 0 auto; width: auto; }

  .dt-table { margin-bottom: 0; }
  .dt-table thead th {
    background: var(--bs-tertiary-bg);
    border-top: 1px solid var(--bs-border-color);
    border-bottom: 1px solid var(--bs-border-color);
    padding: .7rem 1rem;
    font-size: .85rem; font-weight: 600;
    color: var(--bs-secondary-color);
    white-space: nowrap;
  }
  .dt-table tbody td { padding: .7rem 1rem; vertical-align: middle; }
  .dt-table tbody tr:last-child td { border-bottom: 0; }

  .dt-sort {
    all: unset; cursor: pointer; display: inline-flex; align-items: center; gap: .35rem;
  }
  .dt-sort:focus-visible { outline: 2px solid var(--bs-primary); outline-offset: 3px; border-radius: 4px; }
  .dt-sort::after {
    content: ''; width: 0; height: 0;
    border-left: .3rem solid transparent; border-right: .3rem solid transparent;
    border-bottom: .38rem solid currentColor;
    opacity: .3;
  }
  th[aria-sort="ascending"]  .dt-sort::after { opacity: 1; }
  th[aria-sort="descending"] .dt-sort::after { opacity: 1; transform: rotate(180deg); }

  .dt-empty { display: none; text-align: center; padding: 2.5rem 1rem; }
  .dt-empty.is-visible { display: block; }

  .dt-footer {
    display: flex; flex-wrap: wrap; align-items: center; justify-content: space-between;
    gap: .75rem; padding: .85rem 1.25rem .5rem;
    border-top: 1px solid var(--bs-border-color);
    font-size: .9rem;
  }
  .dt-pager { display: flex; align-items: center; gap: .5rem; }
  .dt-pager .btn { min-height: 38px; min-width: 38px; border-radius: .5rem; }

  /* ============ Responsive ============ */
  @media (min-width: 992px) {
    .upload-card { position: sticky; top: 1rem; }
  }
  @media (max-width: 575.98px) {
    .driver-page { padding-top: 1.25rem; }
    .choice-grid { grid-template-columns: repeat(2, 1fr); }
  }
  @media (prefers-reduced-motion: reduce) {
    .choice-grid label, .chalan-thumb { transition: none; }
  }
</style>

<div class="container driver-page">

  <div class="page-head mb-4">
    <h2 class="h3 mb-1">Chalan</h2>
    <p class="text-secondary mb-0">Upload a photo of your chalan and pick the type of work.</p>
  </div>

  <div class="row g-4">

    {{-- Upload form --}}
    <div class="col-lg-5">
      <div class="card upload-card">
        <div class="card-title-row">
          <h3>Upload chalan</h3>
        </div>

        <div class="card-body p-3 p-md-4 pt-2">
          <form method="POST" action="{{ route('driver.chalan.store') }}" enctype="multipart/form-data" id="chalanForm">
            @csrf

            <div class="mb-4">
              <label for="photo" class="form-label">Chalan photo</label>
              <input id="photo" type="file" name="photo" accept="image/*" capture="environment"
                     class="form-control @error('photo') is-invalid @enderror" required>
              @error('photo')<div class="invalid-feedback">{{ $message }}</div>@enderror
              <img id="photoPreview" class="photo-preview mt-2" alt="Selected chalan photo preview">
            </div>

            <fieldset class="mb-4">
              <legend>Type of work</legend>
              <div class="choice-grid">
                @foreach (\App\Models\Chalan::TYPES as $t)
                  <div class="choice">
                    <input type="radio" name="type" id="type-{{ $loop->index }}" value="{{ $t }}"
                           {{ old('type') === $t ? 'checked' : '' }} required>
                    <label for="type-{{ $loop->index }}">{{ $t }}</label>
                  </div>
                @endforeach
              </div>
              @error('type')<div class="text-danger small mt-2">{{ $message }}</div>@enderror
            </fieldset>

            <div class="mb-3" style="display:none">
              <label for="note" class="form-label">Note <span class="text-secondary fw-normal">(optional)</span></label>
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
      <div class="card">
        <div class="card-title-row">
          <h3>My recent chalans</h3>
        </div>

        <div class="card-body px-0 pt-2 pb-2">
          @if ($chalans->isEmpty())
            <div class="text-center py-5 px-4">
              <p class="fw-semibold mb-1">No chalans yet</p>
              <p class="text-secondary mb-0">Your uploaded chalans will appear here.</p>
            </div>
          @else
            <div id="chalanTable">
              {{-- Toolbar --}}
              <div class="dt-toolbar">
                <input type="search" class="form-control dt-search" id="dtSearch"
                       placeholder="Search date or type" aria-label="Search chalans" autocomplete="off">
                <select class="form-select dt-type" id="dtType" aria-label="Filter by type">
                  <option value="">All types</option>
                  @foreach (\App\Models\Chalan::TYPES as $t)
                    <option value="{{ strtolower($t) }}">{{ $t }}</option>
                  @endforeach
                </select>
                <select class="form-select dt-size" id="dtSize" aria-label="Rows per page">
                  <option value="5">5 rows</option>
                  <option value="10" selected>10 rows</option>
                  <option value="25">25 rows</option>
                  <option value="50">50 rows</option>
                </select>
              </div>

              {{-- Table (all screen sizes) --}}
              <div class="table-responsive">
                <table class="table table-hover dt-table">
                  <thead>
                    <tr>
                      <th class="ps-4" scope="col" aria-sort="descending" data-key="date">
                        <button type="button" class="dt-sort">Date</button>
                      </th>
                      <th scope="col" aria-sort="none" data-key="type">
                        <button type="button" class="dt-sort">Type</button>
                      </th>
                      <th class="pe-4 text-end" scope="col">Photo</th>
                    </tr>
                  </thead>
                  <tbody>
                    @foreach ($chalans as $c)
                      <tr data-type="{{ strtolower($c->type) }}">
                        <td class="ps-4" data-sort="{{ $c->created_at->timestamp }}">
                          {{ $c->created_at->format('d M Y, h:i A') }}
                        </td>
                        <td data-sort="{{ strtolower($c->type) }}">
                          <span class="type-badge">{{ $c->type }}</span>
                        </td>
                        <td class="pe-4">
                          <a href="{{ asset('storage/'.$c->photo) }}" target="_blank" rel="noopener" class="d-inline-block float-end">
                            <img class="chalan-thumb" src="{{ asset('storage/'.$c->photo) }}" alt="Chalan photo" loading="lazy">
                          </a>
                        </td>
                      </tr>
                    @endforeach
                  </tbody>
                </table>
              </div>

              <div class="dt-empty" id="dtEmpty">
                <p class="fw-semibold mb-1">No matching chalans</p>
                <p class="text-secondary mb-0">Try a different search or type.</p>
              </div>

              {{-- Footer: count + pager --}}
              <div class="dt-footer">
                <div class="text-secondary" id="dtInfo" aria-live="polite"></div>
                <div class="dt-pager">
                  <button type="button" class="btn btn-outline-secondary" id="dtPrev" aria-label="Previous page">&lsaquo;</button>
                  <span id="dtPage" class="small text-secondary"></span>
                  <button type="button" class="btn btn-outline-secondary" id="dtNext" aria-label="Next page">&rsaquo;</button>
                </div>
              </div>
            </div>
          @endif
        </div>
      </div>
    </div>

  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var photo   = document.getElementById('photo');
    var preview = document.getElementById('photoPreview');
    var form    = document.getElementById('chalanForm');
    var btn     = document.getElementById('submitBtn');

    // Preview the selected photo (and free the previous blob URL)
    if (photo && preview) {
      photo.addEventListener('change', function () {
        if (preview.dataset.url) {
          URL.revokeObjectURL(preview.dataset.url);
          delete preview.dataset.url;
        }
        var file = photo.files && photo.files[0];
        if (!file) { preview.classList.remove('is-visible'); return; }
        var url = URL.createObjectURL(file);
        preview.dataset.url = url;
        preview.src = url;
        preview.classList.add('is-visible');
      });
    }

    // ---------- Data table: search, filter, sort, paginate ----------
    var wrap = document.getElementById('chalanTable');
    if (wrap) {
      var tbody = wrap.querySelector('tbody');
      var rows  = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
      var ths   = wrap.querySelectorAll('th[data-key]');
      var el = {
        search: document.getElementById('dtSearch'),
        type:   document.getElementById('dtType'),
        size:   document.getElementById('dtSize'),
        info:   document.getElementById('dtInfo'),
        page:   document.getElementById('dtPage'),
        prev:   document.getElementById('dtPrev'),
        next:   document.getElementById('dtNext'),
        empty:  document.getElementById('dtEmpty'),
        table:  wrap.querySelector('.table-responsive')
      };
      var state = { q: '', type: '', key: 'date', dir: -1, page: 1, size: 10 };
      var colIndex = { date: 0, type: 1 };

      rows.forEach(function (r) { r._text = r.textContent.toLowerCase().replace(/\s+/g, ' '); });

      function sortVal(r, key) {
        var v = r.cells[colIndex[key]].getAttribute('data-sort');
        return key === 'date' ? Number(v) : v;
      }

      function render() {
        var list = rows.filter(function (r) {
          return (!state.type || r.dataset.type === state.type) &&
                 (!state.q || r._text.indexOf(state.q) !== -1);
        });

        list.sort(function (a, b) {
          var x = sortVal(a, state.key), y = sortVal(b, state.key);
          return (x < y ? -1 : x > y ? 1 : 0) * state.dir;
        });

        var total = list.length;
        var pages = Math.max(1, Math.ceil(total / state.size));
        if (state.page > pages) state.page = pages;
        var from = (state.page - 1) * state.size;
        var shown = list.slice(from, from + state.size);

        rows.forEach(function (r) { r.style.display = 'none'; });
        shown.forEach(function (r) { r.style.display = ''; tbody.appendChild(r); });

        el.table.style.display = total ? '' : 'none';
        el.empty.classList.toggle('is-visible', total === 0);
        el.info.textContent = total
          ? 'Showing ' + (from + 1) + '–' + (from + shown.length) + ' of ' + total
          : '0 results';
        el.page.textContent = 'Page ' + state.page + ' of ' + pages;
        el.prev.disabled = state.page <= 1;
        el.next.disabled = state.page >= pages;

        ths.forEach(function (th) {
          th.setAttribute('aria-sort', th.dataset.key === state.key
            ? (state.dir === 1 ? 'ascending' : 'descending') : 'none');
        });
      }

      var timer;
      el.search.addEventListener('input', function () {
        clearTimeout(timer);
        timer = setTimeout(function () {
          state.q = el.search.value.trim().toLowerCase();
          state.page = 1; render();
        }, 150);
      });
      el.type.addEventListener('change', function () { state.type = el.type.value; state.page = 1; render(); });
      el.size.addEventListener('change', function () { state.size = parseInt(el.size.value, 10); state.page = 1; render(); });
      el.prev.addEventListener('click', function () { state.page--; render(); });
      el.next.addEventListener('click', function () { state.page++; render(); });
      ths.forEach(function (th) {
        th.querySelector('.dt-sort').addEventListener('click', function () {
          var k = th.dataset.key;
          state.dir = (state.key === k) ? -state.dir : (k === 'date' ? -1 : 1);
          state.key = k; state.page = 1; render();
        });
      });

      render();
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
