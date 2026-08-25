@extends('layouts.admin')

@section('content')
<div class="content-wrapper">
    <div class="container">
        <h4>Registrar Usuario</h4>
        <hr>
        <div class="row">
            <div class="col-md-12">
                <form class="form-horizontal" method="POST" action="{{ route('register') }}">
                    {{ csrf_field() }}

                    <div class="form-group{{ $errors->has('name') ? ' has-error' : '' }}">
                        <label for="name" class="control-label">Nombre</label>
                            <input id="name" type="text" class="form-control" name="name" value="{{ old('name') }}" required autofocus>

                            @if ($errors->has('name'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('name') }}</strong>
                                </span>
                            @endif
                        </div>


                    <div class="form-group{{ $errors->has('email') ? ' has-error' : '' }}">
                        <label for="email" class="control-label">Correo Electrónico</label>
                            <input id="email" type="email" class="form-control" name="email" value="{{ old('email') }}" required>

                            @if ($errors->has('email'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('email') }}</strong>
                                </span>
                            @endif
                    </div>

                    <div class="form-group{{ $errors->has('password') ? ' has-error' : '' }}">
                        <label for="password" class="control-label">Clave</label>

                            <input id="password" type="password" class="form-control" name="password" required>

                            @if ($errors->has('password'))
                                <span class="help-block">
                                    <strong>{{ $errors->first('password') }}</strong>
                                </span>
                            @endif
                    </div>

                    <div class="form-group">
                        <label for="password-confirm" class="control-label">Confirmar Clave</label>

                            <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required>
                    </div>


                    <div class="form-group">
                        <label for="password-confirm" class="control-label">Rol</label>
                            <select class="form-control" name="rol">
                                <option value="" selected disabled="">Seleccione un rol</option>
                                @if(Auth::user()->rol == 'ADMIN')
                                    <option value="ADMIN">ADMIN</option>
                                @endif
                                <option value="ASISTENTE">ASISTENTE</option>
                                <option value="CONSULTA">CONSULTA</option>
                                <option value="SOLO VISTA">SOLO VISTA</option>
                                <option value="DIARIO">DIARIO</option>
                            </select>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            Register
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
