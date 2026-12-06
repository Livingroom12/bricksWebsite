@extends('layouts.panel')
@section('title', 'Drivers')

@push('styles')
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/dataTables.bootstrap5.min.css">
    <style>
        .driver-avatar {
            width: 38px;
            height: 38px;
            border-radius: 50%;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: .95rem;
            background: var(--bs-secondary-bg);
            color: var(--bs-body-color);
            flex-shrink: 0;
        }

        .vehicle-plate {
            font-family: ui-monospace, SFMono-Regular, Menlo, monospace;
            font-size: .85rem;
            letter-spacing: .04em;
            padding: .2rem .55rem;
            border: 1px solid var(--bs-border-color);
            border-radius: .375rem;
            background: var(--bs-body-bg);
            white-space: nowrap;
        }

        .drivers-table thead th {
            font-size: .8rem;
            font-weight: 600;
            color: var(--bs-secondary-color);
            border-bottom-width: 1px;
            white-space: nowrap;
        }

        .password-wrap {
            position: relative;
        }

        .password-wrap .form-control {
            padding-right: 2.75rem;
            background-image: none;
        }

        .password-toggle {
            position: absolute;
            top: 0;
            right: 0;
            height: 100%;
            width: 2.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            border: 0;
            background: transparent;
            color: var(--bs-secondary-color);
            border-radius: 0 var(--bs-border-radius) var(--bs-border-radius) 0;
        }

        .password-toggle:hover {
            color: var(--bs-body-color);
        }

        .password-toggle:focus-visible {
            outline: 2px solid var(--bs-primary);
            outline-offset: -2px;
        }

        @media (min-width: 992px) {
            .driver-form-card {
                position: sticky;
                top: 1rem;
            }
        }

        /* DataTables spacing inside the card (card-body has px-0) */
        #driversTable_wrapper>.row {
            margin: 0;
            padding: .75rem 1.5rem;
        }

        #driversTable_wrapper>.row>div {
            padding-left: 0;
            padding-right: 0;
        }

        #driversTable_wrapper .dataTables_length select {
            width: auto;
            display: inline-block;
        }

        #driversTable_wrapper .dataTables_filter input {
            width: 14rem;
            max-width: 100%;
        }

        table.dataTable.drivers-table {
            margin-top: 0 !important;
            margin-bottom: 0 !important;
        }
    </style>
@endpush

@section('content')
    @php
        $fields = [
            'name' => ['label' => 'Full name', 'type' => 'text', 'auto' => 'name', 'col' => 'col-12'],
            'email' => ['label' => 'Email', 'type' => 'email', 'auto' => 'email', 'col' => 'col-12'],
            'phone' => ['label' => 'Phone', 'type' => 'tel', 'auto' => 'tel', 'col' => 'col-sm-6 col-lg-12 col-xl-6'],
            'vehicle_no' => [
                'label' => 'Vehicle no.',
                'type' => 'text',
                'auto' => 'off',
                'col' => 'col-sm-6 col-lg-12 col-xl-6',
            ],
            'password' => ['label' => 'Password', 'type' => 'password', 'auto' => 'new-password', 'col' => 'col-12'],
        ];
    @endphp

    {{-- Page header --}}
    <div class="d-flex flex-wrap align-items-end justify-content-between gap-2 mb-4">
        <div>
            <h2 class="h3 mb-1">Drivers</h2>
            <p class="text-secondary mb-0">Add drivers and see how many chalans each one has.</p>
        </div>
        <span class="badge text-bg-light border fs-6 fw-normal px-3 py-2">
            {{ $drivers->count() }} {{ \Illuminate\Support\Str::plural('driver', $drivers->count()) }}
        </span>
    </div>

    <div class="row g-4">

        {{-- Add driver --}}
        <div class="col-lg-4">
            <div class="card shadow-sm border-0 driver-form-card">
                <div class="card-body p-4">
                    <h3 class="h5 mb-3">Add new driver</h3>

                    <form method="POST" action="{{ route('admin.drivers.store') }}" novalidate>
                        @csrf
                        <div class="row g-3">
                            @foreach ($fields as $name => $f)
                                <div class="{{ $f['col'] }}">
                                    <label for="driver-{{ $name }}"
                                        class="form-label mb-1">{{ $f['label'] }}</label>
                                    <div class="{{ $name === 'password' ? 'password-wrap' : '' }}">
                                        <input id="driver-{{ $name }}" type="{{ $f['type'] }}"
                                            name="{{ $name }}" value="{{ $name === 'password' ? '' : old($name) }}"
                                            autocomplete="{{ $f['auto'] }}"
                                            class="form-control @error($name) is-invalid @enderror">

                                        @if ($name === 'password')
                                            <button type="button" class="password-toggle" id="togglePassword"
                                                aria-label="Show password" aria-pressed="false">
                                                <svg class="icon-eye" width="20" height="20" viewBox="0 0 24 24"
                                                    fill="none" stroke="currentColor" stroke-width="2"
                                                    stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                                    <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                                    <circle cx="12" cy="12" r="3" />
                                                </svg>
                                                <svg class="icon-eye-off d-none" width="20" height="20"
                                                    viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                                                    aria-hidden="true">
                                                    <path
                                                        d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                                                    <path
                                                        d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                                                    <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                                                    <line x1="1" y1="1" x2="23" y2="23" />
                                                </svg>
                                            </button>
                                        @endif
                                    </div>

                                    @error($name)
                                        <div class="invalid-feedback d-block">{{ $message }}</div>
                                    @enderror
                                </div>
                            @endforeach
                        </div>

                        <button type="submit" class="btn btn-brick w-100 mt-4">Add driver</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Driver list --}}
        <div class="col-lg-8">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-white border-0 pt-4 px-4 pb-0">
                    <h3 class="h5 mb-0">All drivers</h3>
                </div>

                <div class="card-body px-0 pb-2">
                    @if ($drivers->isEmpty())
                        <div class="text-center py-5 px-4">
                            <p class="fw-semibold mb-1">No drivers yet</p>
                            <p class="text-secondary mb-0">Use the form to add your first driver.</p>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table id="driversTable" class="table table-hover align-middle mb-0 drivers-table w-100">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Driver</th>
                                        <th>Phone</th>
                                        <th>Password</th>
                                        <th>Vehicle</th>
                                        <th class="text-center">Chalans</th>
                                        <th class="pe-4 text-end"><span class="visually-hidden">Actions</span></th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($drivers as $d)
                                        <tr>
                                            <td class="ps-4" data-order="{{ $d->name }}">
                                                <div class="d-flex align-items-center gap-3">
                                                    <span class="driver-avatar" aria-hidden="true">
                                                        {{ \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($d->name, 0, 1)) }}
                                                    </span>
                                                    <div class="lh-sm">
                                                        <div class="fw-semibold">{{ $d->name }}</div>
                                                        <small class="text-secondary">{{ $d->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>{{ $d->phone ?: '—' }}</td>
                                            <td>
                                                <span class="text-secondary" style="letter-spacing:.15em">••••••••</span>
                                                <button type="button" class="btn btn-sm btn-link js-change-password"
                                                    data-action="{{ route('admin.drivers.password', $d) }}"
                                                    data-name="{{ $d->name }}"
                                                    data-password="{{ $d->plain_password }}">
                                                    Change
                                                </button>
                                            </td>
                                            <td>
                                                @if ($d->vehicle_no)
                                                    <span class="vehicle-plate">{{ $d->vehicle_no }}</span>
                                                @else
                                                    —
                                                @endif
                                            </td>
                                            <td class="text-center" data-order="{{ $d->chalans_count }}">
                                                <span
                                                    class="badge rounded-pill text-bg-secondary">{{ $d->chalans_count }}</span>
                                            </td>
                                            <td class="pe-4 text-end">
                                                <button type="button"
                                                    class="btn btn-sm btn-outline-danger js-delete-driver"
                                                    data-action="{{ route('admin.drivers.destroy', $d) }}"
                                                    data-name="{{ $d->name }}"
                                                    data-chalans="{{ $d->chalans_count }}">
                                                    Delete
                                                </button>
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

    {{-- One shared delete confirmation --}}
    <div class="modal fade" id="deleteDriverModal" tabindex="-1" aria-labelledby="deleteDriverTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="deleteDriverForm" class="modal-content">
                @csrf
                @method('DELETE')
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title" id="deleteDriverTitle">Delete driver?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="mb-0">
                        <strong id="deleteDriverName"></strong> and all
                        <strong id="deleteDriverChalans"></strong> of their chalans will be deleted. This can't be undone.
                    </p>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger">Delete driver</button>
                </div>
            </form>
        </div>
    </div>

    {{-- Change password modal --}}
    <div class="modal fade" id="passwordModal" tabindex="-1" aria-labelledby="passwordModalTitle" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form method="POST" id="passwordForm" class="modal-content" novalidate>
                @csrf
                @method('PUT')
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title" id="passwordModalTitle">Change password</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <p class="text-secondary">Driver: <strong id="passwordDriverName"></strong></p>

                    @foreach ([
            'current_password' => 'Current password',
            'password' => 'New password',
            'password_confirmation' => 'Confirm new password',
        ] as $n => $label)
                        <div class="mb-3">
                            <label for="pw-{{ $n }}" class="form-label mb-1">{{ $label }}</label>

                            <div class="password-wrap">
                                <input type="password" id="pw-{{ $n }}" name="{{ $n }}"
                                    autocomplete="new-password" @if ($n === 'current_password') disabled @endif
                                    class="form-control @if ($errors->updatePassword->has($n)) is-invalid @endif">

                                <button type="button" class="password-toggle js-toggle-password"
                                    data-target="pw-{{ $n }}" aria-label="Show password"
                                    aria-pressed="false">
                                    <svg class="icon-eye" width="20" height="20" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z" />
                                        <circle cx="12" cy="12" r="3" />
                                    </svg>
                                    <svg class="icon-eye-off d-none" width="20" height="20" viewBox="0 0 24 24"
                                        fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round" aria-hidden="true">
                                        <path
                                            d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94" />
                                        <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19" />
                                        <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24" />
                                        <line x1="1" y1="1" x2="23" y2="23" />
                                    </svg>
                                </button>
                            </div>

                            @if ($errors->updatePassword->has($n))
                                <div class="invalid-feedback d-block">{{ $errors->updatePassword->first($n) }}</div>
                            @endif
                        </div>
                    @endforeach
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-brick">Update password</button>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.8/js/dataTables.bootstrap5.min.js"></script>
    <script>
        $(function() {
            // ---- DataTable ----
            if ($('#driversTable').length) {
                $('#driversTable').DataTable({
                    pageLength: 10,
                    lengthMenu: [
                        [10, 25, 50, 100],
                        [10, 25, 50, 100]
                    ],
                    order: [
                        [0, 'asc']
                    ],
                    columnDefs: [{
                            orderable: false,
                            searchable: false,
                            targets: [3, 5]
                        } // Actions column
                    ],
                    language: {
                        search: 'Search:',
                        lengthMenu: 'Show _MENU_ drivers',
                        info: 'Showing _START_ to _END_ of _TOTAL_ drivers',
                        infoEmpty: 'No drivers',
                        zeroRecords: 'No matching drivers found.',
                        paginate: {
                            previous: 'Prev',
                            next: 'Next'
                        }
                    }
                });
            }

            // ---- Show / hide password ----
            var pwInput = document.getElementById('driver-password');
            var pwToggle = document.getElementById('togglePassword');
            if (pwInput && pwToggle) {
                pwToggle.addEventListener('click', function() {
                    var show = pwInput.type === 'password';
                    pwInput.type = show ? 'text' : 'password';
                    pwToggle.setAttribute('aria-pressed', show);
                    pwToggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                    pwToggle.querySelector('.icon-eye').classList.toggle('d-none', show);
                    pwToggle.querySelector('.icon-eye-off').classList.toggle('d-none', !show);
                });
            }

            // ---- Delete modal ----
            var modalEl = document.getElementById('deleteDriverModal');
            if (!modalEl || !window.bootstrap) return;

            var modal = new bootstrap.Modal(modalEl);
            var form = document.getElementById('deleteDriverForm');

            // Delegated on the table: DataTables only keeps the current page's rows in the DOM,
            // so binding directly to each button would break on other pages / after search / sort.
            $(document).on('click', '.js-delete-driver', function() {
                form.setAttribute('action', this.dataset.action);
                document.getElementById('deleteDriverName').textContent = this.dataset.name;
                document.getElementById('deleteDriverChalans').textContent = this.dataset.chalans;
                modal.show();
            });


            // ---- Show / hide password (modal ni badhi fields) ----
            $(document).on('click', '.js-toggle-password', function() {
                var input = document.getElementById(this.dataset.target);
                if (!input) return;

                var show = input.type === 'password';
                input.type = show ? 'text' : 'password';
                this.setAttribute('aria-pressed', show);
                this.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
                this.querySelector('.icon-eye').classList.toggle('d-none', show);
                this.querySelector('.icon-eye-off').classList.toggle('d-none', !show);
            });

            // ---- Change password modal ----
            var pwModalEl = document.getElementById('passwordModal');
            if (pwModalEl && window.bootstrap) {
                var pwModal = new bootstrap.Modal(pwModalEl);
                var pwForm = document.getElementById('passwordForm');

                $(document).on('click', '.js-change-password', function() {
                    pwForm.reset();

                    // 👇 NAVU: badhi fields fari hidden karo + eye icon reset karo
                    pwForm.querySelectorAll('input[id^="pw-"]').forEach(function(i) {
                        i.type = 'password';
                    });
                    pwForm.querySelectorAll('.js-toggle-password').forEach(function(b) {
                        b.setAttribute('aria-pressed', 'false');
                        b.setAttribute('aria-label', 'Show password');
                        b.querySelector('.icon-eye').classList.remove('d-none');
                        b.querySelector('.icon-eye-off').classList.add('d-none');
                    });

                    pwForm.querySelectorAll('.is-invalid').forEach(function(el) {
                        el.classList.remove('is-invalid');
                    });
                    pwForm.querySelectorAll('.invalid-feedback').forEach(function(el) {
                        el.remove();
                    });
                    pwForm.setAttribute('action', this.dataset.action);
                    document.getElementById('passwordDriverName').textContent = this.dataset.name;

                    document.getElementById('pw-current_password').value = this.dataset.password || '';

                    pwModal.show();
                });
                @if ($errors->updatePassword->any())
                    // Re-open the modal with errors after a failed submit
                    pwForm.setAttribute('action',
                        "{{ route('admin.drivers.password', request()->route('driver') ?? session('password_driver')) }}"
                    );
                    pwModal.show();
                @endif
            }
        });
    </script>
@endpush
