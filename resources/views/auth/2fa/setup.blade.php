@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Configurar Autenticación de Dos Factores</h2>

        <p>1. Escanea este código QR con Google Authenticator:</p>

        {{-- Renderizar QR con una librería o imagen externa --}}
        {!! QrCode::format('svg')->size(200)->generate($qrCodeUrl) !!}

        <p>2. O ingresa este código manualmente:</p>
        <code>{{ $user->google2fa_secret }}</code>

        <form method="POST" action="{{ route('2fa.enable') }}">
            @csrf
            <div class="form-group mt-3">
                <label>Código de verificación:</label>
                <input type="text" name="code" class="form-control" placeholder="123456" required>
            </div>
            <button type="submit" class="btn btn-primary">Activar 2FA</button>
        </form>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endsection
