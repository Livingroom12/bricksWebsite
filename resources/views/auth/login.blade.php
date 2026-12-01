@extends('layouts.app')
@section('title', ucfirst($role) . ' Login')

@section('content')
<style>
  .password-wrap { position: relative; }
  .password-wrap .form-control { padding-right: 2.75rem; background-image: none; }
  .password-toggle {
    position: absolute; top: 0; right: 0; height: 100%; width: 2.75rem;
    display: flex; align-items: center; justify-content: center;
    border: 0; background: transparent; color: var(--bs-secondary-color);
    border-radius: 0 var(--bs-border-radius) var(--bs-border-radius) 0;
  }
  .password-toggle:hover { color: var(--bs-body-color); }
  .password-toggle:focus-visible { outline: 2px solid var(--bs-primary); outline-offset: -2px; }
</style>

<div class="container">
  <div class="login-box shadow-sm">
    <h3 class="mb-1">{{ ucfirst($role) }} Login</h3>
    <p class="text-secondary">{{ $role === 'admin' ? 'Log in to view the dashboard.' : 'Log in to upload chalans.' }}</p>

    <form method="POST" action="{{ route($role . '.login') }}">
      @csrf

      <div class="mb-3">
        <label for="email" class="form-label">Email</label>
        <input id="email" type="email" name="email" value="{{ old('email') }}"
               class="form-control @error('email') is-invalid @enderror"
               autocomplete="email" required autofocus>
        @error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>

      <div class="mb-3">
        <label for="password" class="form-label">Password</label>
        <div class="password-wrap">
          <input id="password" type="password" name="password"
                 class="form-control @error('password') is-invalid @enderror"
                 autocomplete="current-password" required>

          <button type="button" class="password-toggle" id="togglePassword"
                  aria-label="Show password" aria-pressed="false">
            {{-- eye: shown while password is hidden --}}
            <svg class="icon-eye" width="20" height="20" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
              <circle cx="12" cy="12" r="3"/>
            </svg>
            {{-- eye-off: shown while password is visible --}}
            <svg class="icon-eye-off d-none" width="20" height="20" viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
              <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
              <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
              <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
              <line x1="1" y1="1" x2="23" y2="23"/>
            </svg>
          </button>
        </div>
        @error('password')<div class="invalid-feedback d-block">{{ $message }}</div>@enderror
      </div>

      <div class="form-check mb-3">
        <input type="checkbox" name="remember" class="form-check-input" id="remember">
        <label for="remember" class="form-check-label">Remember me</label>
      </div>

      <button type="submit" class="btn btn-brick w-100">Login</button>
    </form>
  </div>
</div>

<script>
  document.addEventListener('DOMContentLoaded', function () {
    var input = document.getElementById('password');
    var toggle = document.getElementById('togglePassword');
    if (!input || !toggle) return;

    toggle.addEventListener('click', function () {
      var show = input.type === 'password';
      input.type = show ? 'text' : 'password';
      toggle.setAttribute('aria-pressed', show);
      toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
      toggle.querySelector('.icon-eye').classList.toggle('d-none', show);
      toggle.querySelector('.icon-eye-off').classList.toggle('d-none', !show);
    });
  });
</script>
@endsection
