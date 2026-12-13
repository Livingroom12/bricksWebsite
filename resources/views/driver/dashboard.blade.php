@extends('layouts.panel')
@section('title', 'Driver')

@section('content')
    <link href="{{ asset('css/driver_dashboard.css') }}" rel="stylesheet">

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
                        <form method="POST" action="{{ route('driver.chalan.store') }}" enctype="multipart/form-data"
                            id="chalanForm">
                            @csrf

                            <div class="mb-4">
                                <label for="photo" class="form-label">Chalan photo</label>
                                <input id="photo" type="file" name="photo" accept="image/*" capture="environment"
                                    class="form-control @error('photo') is-invalid @enderror" required>
                                @error('photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <img id="photoPreview" class="photo-preview mt-2" alt="Selected chalan photo preview">
                            </div>

                            <fieldset class="mb-4">
                                <legend>Type of work</legend>
                                <div class="choice-grid">
                                    @foreach (\App\Models\Chalan::TYPES as $t)
                                        <div class="choice">
                                            <input type="radio" name="type" id="type-{{ $loop->index }}"
                                                value="{{ $t }}" {{ old('type') === $t ? 'checked' : '' }}
                                                required>
                                            <label for="type-{{ $loop->index }}">{{ $t }}</label>
                                        </div>
                                    @endforeach
                                </div>
                                @error('type')
                                    <div class="text-danger small mt-2">{{ $message }}</div>
                                @enderror
                            </fieldset>

                            <div class="mb-3" style="display:none">
                                <label for="note" class="form-label">Note <span
                                        class="text-secondary fw-normal">(optional)</span></label>
                                <input id="note" type="text" name="note" value="{{ old('note') }}"
                                    class="form-control @error('note') is-invalid @enderror" maxlength="255">
                                @error('note')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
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
                                                        <a href="{{ asset($c->photo) }}" target="_blank"
                                                            rel="noopener noreferrer" class="d-inline-block float-end">

                                                            <img class="chalan-thumb" src="{{ asset($c->photo) }}"
                                                                alt="Chalan photo" loading="lazy"
                                                                onerror="this.src='{{ asset('images/no-image.png') }}'">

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
                                        <button type="button" class="btn btn-outline-secondary" id="dtPrev"
                                            aria-label="Previous page">&lsaquo;</button>
                                        <span id="dtPage" class="small text-secondary"></span>
                                        <button type="button" class="btn btn-outline-secondary" id="dtNext"
                                            aria-label="Next page">&rsaquo;</button>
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
        document.addEventListener('DOMContentLoaded', function() {
            var photo = document.getElementById('photo');
            var preview = document.getElementById('photoPreview');
            var form = document.getElementById('chalanForm');
            var btn = document.getElementById('submitBtn');

            // Preview the selected photo (and free the previous blob URL)
            if (photo && preview) {
                photo.addEventListener('change', function() {
                    if (preview.dataset.url) {
                        URL.revokeObjectURL(preview.dataset.url);
                        delete preview.dataset.url;
                    }
                    var file = photo.files && photo.files[0];
                    if (!file) {
                        preview.classList.remove('is-visible');
                        return;
                    }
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
                var rows = Array.prototype.slice.call(tbody.querySelectorAll('tr'));
                var ths = wrap.querySelectorAll('th[data-key]');
                var el = {
                    search: document.getElementById('dtSearch'),
                    type: document.getElementById('dtType'),
                    size: document.getElementById('dtSize'),
                    info: document.getElementById('dtInfo'),
                    page: document.getElementById('dtPage'),
                    prev: document.getElementById('dtPrev'),
                    next: document.getElementById('dtNext'),
                    empty: document.getElementById('dtEmpty'),
                    table: wrap.querySelector('.table-responsive')
                };
                var state = {
                    q: '',
                    type: '',
                    key: 'date',
                    dir: -1,
                    page: 1,
                    size: 10
                };
                var colIndex = {
                    date: 0,
                    type: 1
                };

                rows.forEach(function(r) {
                    r._text = r.textContent.toLowerCase().replace(/\s+/g, ' ');
                });

                function sortVal(r, key) {
                    var v = r.cells[colIndex[key]].getAttribute('data-sort');
                    return key === 'date' ? Number(v) : v;
                }

                function render() {
                    var list = rows.filter(function(r) {
                        return (!state.type || r.dataset.type === state.type) &&
                            (!state.q || r._text.indexOf(state.q) !== -1);
                    });

                    list.sort(function(a, b) {
                        var x = sortVal(a, state.key),
                            y = sortVal(b, state.key);
                        return (x < y ? -1 : x > y ? 1 : 0) * state.dir;
                    });

                    var total = list.length;
                    var pages = Math.max(1, Math.ceil(total / state.size));
                    if (state.page > pages) state.page = pages;
                    var from = (state.page - 1) * state.size;
                    var shown = list.slice(from, from + state.size);

                    rows.forEach(function(r) {
                        r.style.display = 'none';
                    });
                    shown.forEach(function(r) {
                        r.style.display = '';
                        tbody.appendChild(r);
                    });

                    el.table.style.display = total ? '' : 'none';
                    el.empty.classList.toggle('is-visible', total === 0);
                    el.info.textContent = total ?
                        'Showing ' + (from + 1) + '–' + (from + shown.length) + ' of ' + total :
                        '0 results';
                    el.page.textContent = 'Page ' + state.page + ' of ' + pages;
                    el.prev.disabled = state.page <= 1;
                    el.next.disabled = state.page >= pages;

                    ths.forEach(function(th) {
                        th.setAttribute('aria-sort', th.dataset.key === state.key ?
                            (state.dir === 1 ? 'ascending' : 'descending') : 'none');
                    });
                }

                var timer;
                el.search.addEventListener('input', function() {
                    clearTimeout(timer);
                    timer = setTimeout(function() {
                        state.q = el.search.value.trim().toLowerCase();
                        state.page = 1;
                        render();
                    }, 150);
                });
                el.type.addEventListener('change', function() {
                    state.type = el.type.value;
                    state.page = 1;
                    render();
                });
                el.size.addEventListener('change', function() {
                    state.size = parseInt(el.size.value, 10);
                    state.page = 1;
                    render();
                });
                el.prev.addEventListener('click', function() {
                    state.page--;
                    render();
                });
                el.next.addEventListener('click', function() {
                    state.page++;
                    render();
                });
                ths.forEach(function(th) {
                    th.querySelector('.dt-sort').addEventListener('click', function() {
                        var k = th.dataset.key;
                        state.dir = (state.key === k) ? -state.dir : (k === 'date' ? -1 : 1);
                        state.key = k;
                        state.page = 1;
                        render();
                    });
                });

                render();
            }

            // Prevent double uploads on slow connections
            if (form && btn) {
                form.addEventListener('submit', function() {
                    if (!form.checkValidity()) return;
                    btn.disabled = true;
                    btn.textContent = 'Uploading…';
                });
            }
        });
    </script>
@endsection
