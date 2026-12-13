
@extends('layouts.app')
@section('title', ucfirst($role) . ' Login')

@section('content')

<style>
    /* Main page */
    .login-page {
        min-height: calc(100vh - 60px);
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 30px 15px;
        width: 100%;
    }

    /* Login card */
    .login-box {
        width: 100%;
        max-width: 430px;
        padding: 35px;
        background: #fff;
        border-radius: 14px;
        box-shadow: 0 5px 25px rgba(0, 0, 0, 0.08);
    }

    .login-box h3 {
        font-size: 26px;
        font-weight: 700;
        margin-bottom: 8px;
    }

    .login-box p {
        font-size: 14px;
        margin-bottom: 25px;
    }

    /* Input fields */
    .login-box .form-control {
        width: 100%;
        min-height: 46px;
        font-size: 15px;
        border-radius: 7px;
    }

    .login-box .form-label {
        font-weight: 500;
        font-size: 14px;
        margin-bottom: 7px;
    }

    /* Password toggle */
    .password-wrap {
        position: relative;
    }

    .password-wrap .form-control {
        padding-right: 45px;
        background-image: none;
    }

    .password-toggle {
        position: absolute;
        top: 0;
        right: 0;
        height: 100%;
        width: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border: 0;
        background: transparent;
        color: var(--bs-secondary-color);
        border-radius: 0 7px 7px 0;
        cursor: pointer;
    }

    .password-toggle:hover {
        color: var(--bs-body-color);
    }

    .password-toggle:focus-visible {
        outline: 2px solid var(--bs-primary);
        outline-offset: -2px;
    }

    /* Remember me */
    .login-box .form-check-label {
        font-size: 14px;
    }

    /* Login button */
    .login-box .btn-brick {
        width: 100%;
        min-height: 46px;
        font-size: 16px;
        font-weight: 600;
        border-radius: 7px;
    }

    /* Tablet */
    @media (max-width: 768px) {
        .login-page {
            padding: 25px 20px;
        }

        .login-box {
            max-width: 420px;
            padding: 30px;
        }
    }

    /* Mobile */
    @media (max-width: 480px) {
        .login-page {
            min-height: calc(100vh - 50px);
            padding: 20px 14px;
        }

        .login-box {
            padding: 25px 20px;
            border-radius: 12px;
        }

        .login-box h3 {
            font-size: 23px;
        }

        .login-box p {
            font-size: 13px;
        }

        .login-box .form-control {
            min-height: 44px;
            font-size: 14px;
        }

        .login-box .btn-brick {
            min-height: 44px;
        }
    }

    /* Very small mobile screens */
    @media (max-width: 360px) {
        .login-box {
            padding: 20px 15px;
        }

        .login-box h3 {
            font-size: 21px;
        }
    }
</style>

<div class="login-page">
    <div class="login-box">

        <h3>{{ ucfirst($role) }} Login</h3>

        <p class="text-secondary">
            {{ $role === 'admin'
                ? 'Log in to view the dashboard.'
                : 'Log in to upload chalans.' }}
        </p>

        <form method="POST" action="{{ route($role . '.login') }}">
            @csrf

            {{-- Email --}}
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>

                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    class="form-control @error('email') is-invalid @enderror"
                    autocomplete="email"
                    required
                    autofocus
                >

                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Password --}}
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>

                <div class="password-wrap">
                    <input
                        id="password"
                        type="password"
                        name="password"
                        class="form-control @error('password') is-invalid @enderror"
                        autocomplete="current-password"
                        required
                    >

                    <button
                        type="button"
                        class="password-toggle"
                        id="togglePassword"
                        aria-label="Show password"
                        aria-pressed="false"
                    >
                        <svg class="icon-eye" width="20" height="20"
                             viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>

                        <svg class="icon-eye-off d-none" width="20" height="20"
                             viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M17.94 17.94A10.94 10.94 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
                            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
                            <path d="M14.12 14.12a3 3 0 1 1-4.24-4.24"/>
                            <line x1="1" y1="1" x2="23" y2="23"/>
                        </svg>
                    </button>
                </div>

                @error('password')
                    <div class="invalid-feedback d-block">
                        {{ $message }}
                    </div>
                @enderror
            </div>

            {{-- Remember me --}}
            <div class="form-check mb-4">
                <input
                    type="checkbox"
                    name="remember"
                    class="form-check-input"
                    id="remember"
                >
                <label for="remember" class="form-check-label">
                    Remember me
                </label>
            </div>

            {{-- Login button --}}
            <button type="submit" class="btn btn-brick">
                Login
            </button>

        </form>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const input = document.getElementById('password');
        const toggle = document.getElementById('togglePassword');

        if (!input || !toggle) return;

        toggle.addEventListener('click', function () {
            const show = input.type === 'password';

            input.type = show ? 'text' : 'password';

            toggle.setAttribute('aria-pressed', show);
            toggle.setAttribute(
                'aria-label',
                show ? 'Hide password' : 'Show password'
            );

            toggle.querySelector('.icon-eye')
                .classList.toggle('d-none', show);

            toggle.querySelector('.icon-eye-off')
                .classList.toggle('d-none', !show);
        });
    });
</script>

@endsection
