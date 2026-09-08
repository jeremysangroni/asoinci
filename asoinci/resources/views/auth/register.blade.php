@extends('layouts.admin')

@section('content')
<div class="content-wrapper">
    <div class="container-fluid">
        <!-- Page Header -->
        <div class="row align-items-center mb-4">
            <div class="col">
                <h4 class="mb-1 font-weight-bold">Registrar Usuario</h4>
                <p class="text-muted small mb-0">Crea una nueva cuenta de usuario asignando sus credenciales y rol en el sistema.</p>
            </div>
        </div>

        <!-- Card Container -->
        <div class="card mb-4">
            <div class="card-header bg-white">
                <span class="font-weight-bold"><i class="fa fa-user-plus mr-2 text-success"></i> Formulario de Registro</span>
            </div>
            <div class="card-body">
                <form class="form-horizontal" method="POST" action="{{ route('register') }}">
                    {{ csrf_field() }}

                    <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
                        <label for="name" class="control-label">Nombre</label>
                        <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required autofocus>

                        @if ($errors->has('name'))
                            <span class="help-block text-danger small">
                                <strong>{{ $errors->first('name') }}</strong>
                            </span>
                        @endif
                    </div>

                    <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                        <label for="email" class="control-label">Correo Electrónico</label>
                        <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>

                        @if ($errors->has('email'))
                            <span class="help-block text-danger small">
                                <strong>{{ $errors->first('email') }}</strong>
                            </span>
                        @endif
                    </div>

                    <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                        <label for="password" class="control-label">Clave</label>
                        <input id="password" type="password" class="form-control" name="password" required>

                        @if ($errors->has('password'))
                            <span class="help-block text-danger small">
                                <strong>{{ $errors->first('password') }}</strong>
                            </span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label for="password-confirm" class="control-label">Confirmar Clave</label>
                        <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                    </div>

                    <div class="form-group">
                        <label for="rol" class="control-label">Rol</label>
                        <select class="form-control" name="rol" id="rol">
                            <option value="" selected disabled="">Seleccione un rol</option>
                            @if(Auth::user()->rol == 'ADMIN')
                                <option value="ADMIN">ADMIN</option>
                            @endif
                            <option value="ASISTENTE">ASISTENTE</option>
                            <option value="CONSULTA">CONSULTA</option>
                            <option value="SOLO VISTA">SOLO VISTA</option>
                            <option value="DIARIO">DIARIO</option>
                            <option value="ACCESO API">ACCESO API</option>
                            <option value="CSV">CSV</option>
                        </select>
                    </div>

                    <div class="form-group mb-0 mt-4">
                        <button type="submit" class="btn btn-primary btn-block">
                            Registrar Usuario
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
