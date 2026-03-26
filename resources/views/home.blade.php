@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">Dashboard</div>

                    <div class="card-body">
                        @if (session('status'))
                            <div class="alert alert-success" role="alert">
                                {{ session('status') }}
                            </div>
                        @endif

                        You are logged in!
                        <div class="d-flex flex-column" style="row-gap: 10px">
                            @if(!auth()->user()->is_2FA_enabled())
                                <a href="{{ route('2fa.setup') }}" class="btn btn-primary">Configurar 2fa</a>
                            @else

                                @if(auth()->user()->google2fa_enabled)
                                    {{-- Ya tiene 2FA activo → mostrar botón para desactivar --}}
                                    <form method="POST" action="{{ route('2fa.disable') }}" class="w-100">
                                        @csrf
                                        <button type="submit" class="btn btn-danger btn-block">
                                            Desactivar 2FA
                                        </button>
                                    </form>

                                @else

                                    {{-- No tiene 2FA → mostrar botón para ir al setup --}}
                                    <a href="{{ route('2fa.setup') }}" class="btn btn-success btn-block">
                                        Activar 2FA
                                    </a>

                                @endif

                                <a href="{{ route('payments.confirm') }}" class="btn btn-dark btn-block">Confirmar pago</a>

                            @endif

                        </div>

                        @if(session()->has('success'))
                            <div class="alert alert-success mt-3">{{ session('success') }}</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
