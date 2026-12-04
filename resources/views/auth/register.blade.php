@extends('layouts.app')

@section('content')
<div class="auth-shell">
    <div class="auth-card">
        <div class="auth-brand"><span class="brand-mark">MEF</span> Consulta de Pagos</div>
        <h1 class="auth-title">Crear cuenta</h1>
        <p class="auth-sub">Usamos tu CI y código IC para consultar tus pagos.</p>

        <form method="POST" action="{{ route('register') }}">
            @csrf
                        <div class="mb-3">
                            <label for="name" class="form-label">Nombre completo</label>
                            <input id="name" type="text" class="form-control @error('name') is-invalid @enderror" name="name" value="{{ old('name') }}" autocomplete="name" autofocus required>
                            @error('name')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">Correo electrónico</label>
                            <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" autocomplete="email" required>
                            @error('email')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                        </div>
            <div class="row g-3 mb-3">
                <div class="col-sm-5">
                    <label for="ci" class="form-label">Cédula (CI)</label>
                    <input id="ci" type="text" inputmode="numeric" class="form-control @error('ci') is-invalid @enderror" name="ci" value="{{ old('ci') }}" placeholder="1234567" required>
                    @error('ci')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                </div>
                <div class="col-sm-7">
                    <label for="cod_ic" class="form-label">Código IC</label>
                    <input id="cod_ic" type="text" class="form-control @error('cod_ic') is-invalid @enderror" name="cod_ic" value="{{ old('cod_ic') }}" placeholder="015-18061991-153" required>
                    @error('cod_ic')<span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>@enderror
                </div>
            </div>
                        <div class="mb-3">
                            <label for="password" class="form-label">Contraseña</label>
                            <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" autocomplete="new-password" required>
                            @error('password')
                                <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                            @enderror
                                <div class="form-text">Mínimo 8 caracteres.</div>
                        </div>
            <div class="mb-4">
                <label for="password-confirm" class="form-label">Repetir contraseña</label>
                <input id="password-confirm" type="password" class="form-control" name="password_confirmation" autocomplete="new-password" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Crear cuenta</button>
        </form>

        <p class="auth-alt">¿Ya tienes cuenta? <a href="{{ route('login') }}" class="fw-semibold">Ingresar</a></p>
    </div>
</div>
@endsection
