@extends('layouts.admin')


@section('content')
<div class="content-wrapper">
	<div class="container-fluid">
		<h4>Usuarios</h4>
		<hr>
		<a href="register" class="btn btn-primary" style="color:#FFFFFF;">Nuevo Usuario</a>
		<br><br>
		<table class="table table-bordered table-hover">
			<thead class="text-center">
					<th>Nombre</th>
					<th>Correo</th>
					<th>Rol</th>
					@if(Auth::user()->rol == 'ADMIN')
						<th>Editar</th>
					@endif
					<th>Eliminar</th>
			</thead>
			<tbody>
				@foreach($users as $user)
				<tr>
					<td class="text-center">{{$user['name']}}</td>
					<td class="text-center">{{$user['email']}}</td>
					<td class="text-center">{{$user['rol']}}</td>
					@if(Auth::user()->rol == 'ADMIN')
						<td class="text-center">
							<button type="submit" class="btn btn-warning" data-toggle="modal" data-target="#changeRol" data-whatever="{{$user}}">Cambiar Rol</button>
						</td>
					@endif
					<td class="text-center">
						<form action="{{action('HomeController@eliminarUsuario')}}" method="POST">
							{{ csrf_field() }}
							<button type="submit" class="btn btn-danger">Eliminar</button>
							<input type="hidden" name="id" value="{{$user['id']}}">
						</form>
					</td>
				</tr>
				@endforeach
			</tbody>
		</table>
		{{$users->links()}}
	</div>

	<!--CHANGE ROL-->
	<div class="modal fade" tabindex="-1" role="dialog" id="changeRol">
	  <div class="modal-dialog" role="document">
	    <div class="modal-content">
	      <div class="modal-header">
	      	<h4 class="modal-title">Language Content</h4>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	      </div>
	        <form action="{{ action('HomeController@ChangeRol') }}" method="post" enctype="multipart/form-data">
	          {{ csrf_field() }}  
	          <div class="modal-body">
	                <div class="form-group">
	                    <label>Rol:</label>
	                    <select class="form-control" name="rol" id="rol">
                            <option value="" selected disabled="">Seleccione un rol</option>
                            <option value="ADMIN">ADMIN</option>
                            <option value="ASISTENTE">ASISTENTE</option>
                            <option value="CONSULTA">CONSULTA</option>
                            <option value="SOLO VISTA">SOLO VISTA</option>
                            <option value="DIARIO">DIARIO</option>
                        </select>
	                </div>
	                <input type="hidden" name="user_id" id="user_id">
	          </div>
	          <input type="hidden" name="language" value="{{Request::get('language')}}">
	          <div class="modal-footer">
	            <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
	            <button type="submit" class="btn btn-primary">Save changes</button>
	          </div>
	        </form>
	    </div><!-- /.modal-content -->
	  </div><!-- /.modal-dialog -->
	</div>

</div>
<script type="text/javascript">
	$('#changeRol').on('show.bs.modal', function (event) {
      var button = $(event.relatedTarget) // Button that triggered the modal
      var recipient = button.data('whatever') // Extract info from data-* attributes
      // If necessary, you could initiate an AJAX request here (and then do the updating in a callback).
      // Update the modal's content. We'll use jQuery here, but you could use a data binding library or other methods instead.
      var modal = $(this)
      modal.find('.modal-body #rol').val(recipient.rol)
      modal.find('.modal-body #user_id').val(recipient.id)
    });
</script>


@endsection