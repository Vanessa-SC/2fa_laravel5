@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Verificación de Dos Factores</h2>
        <p>Ingresa el código de tu aplicación autenticadora:</p>

        <form method="POST" action="{{ route('2fa.verify.post') }}">
            @csrf
            <div class="form-group">
                <input type="text"
                    name="one_time_password"
                    class="form-control"
                    placeholder="Código de 6 dígitos"
                    autofocus required>
                @error('one_time_password')
                    <span class="text-danger">{{ $message }}</span>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary mt-2">Verificar</button>
        </form>
    </div>
@endsection
