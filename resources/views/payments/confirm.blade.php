{{-- resources/views/payments/confirm.blade.php --}}
@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Confirmar Pago</h2>

        <form method="POST" action="{{ route('payments.process') }}">
            @csrf

            <div class="form-group">
                <label>Monto</label>
                <input type="number" name="amount" class="form-control" required value="{{ old('amount') }}">
            </div>

            <div class="form-group">
                <label>Destinatario</label>
                <input type="text" name="recipient" class="form-control" required value="{{ old('recipient') }}">
            </div>

            @if($requires2fa)
                <div class="form-group mt-3">
                    <label>Código de autenticación (Google Authenticator)</label>
                    <input type="text"
                        name="otp_code"
                        class="form-control"
                        placeholder="Código de 6 dígitos"
                        maxlength="6"
                        autocomplete="off"
                        required>
                    @error('otp_code')
                        <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            @endif

            <button type="submit" class="btn btn-success mt-3">
                Autorizar Pago
            </button>
        </form>

    </div>
@endsection
