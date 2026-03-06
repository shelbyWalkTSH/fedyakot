@extends('layouts.app')

@section('content')

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card border-0 shadow-lg rounded-4">
                <div class="card-header bg-dark text-white text-center py-3 rounded-top-4">
                    <h4 class="mb-0 fw-bold">Регистрация в PRO GYM</h4>
                </div>

                <div class="card-body p-4">

                    <form method="POST" action="{{ route('register') }}">
                        @csrf

                        {{-- Имя --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Имя</label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   class="form-control @error('name') is-invalid @enderror"
                                   required>

                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Email --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email"
                                   name="email"
                                   value="{{ old('email') }}"
                                   class="form-control @error('email') is-invalid @enderror"
                                   required>

                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Пароль --}}
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Пароль</label>
                            <input type="password"
                                   name="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   required>

                            @error('password')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Подтверждение --}}
                        <div class="mb-4">
                            <label class="form-label fw-semibold">Подтверждение пароля</label>
                            <input type="password"
                                   name="password_confirmation"
                                   class="form-control"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-danger w-100 py-2 fw-semibold rounded-3">
                            Зарегистрироваться
                        </button>

                    </form>

                    <div class="text-center mt-4">
                        Уже есть аккаунт?
                        <a href="{{ route('login') }}" class="fw-semibold text-danger text-decoration-none">
                            Войти
                        </a>
                    </div>

                </div>
            </div>

        </div>
    </div>
</div>

@endsection