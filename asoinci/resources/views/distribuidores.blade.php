@extends('layouts.admin')


@section('content')
<div class="content-wrapper">
	<div class="container-fluid">
		<h4>Distribuidores</h4>
		<hr>
		<button class="btn btn-primary" data-toggle="modal" data-target="#myModal">Nuevo Distribuidor</button>
		<br><br>
		<table class="table table-bordered table-hover">
			<thead class="text-center">
					<th>#</th>
					<th>Circuito</th>
					<th>Accion</th>
			</thead>
			<tbody>
				@foreach($distribuidores as $distribuidor)
				<tr>
					<td class="text-center">{{$distribuidor['dl_cod']}}</td>
					<td class="text-center">{{$distribuidor['dl_name']}}</td>
					<td class="text-center">
						<form action="{{action('HomeController@eliminarDistribuidor')}}" method="POST">
							{{ csrf_field() }}
							<button type="submit" class="btn btn-danger">Eliminar</button>
							<input type="hidden" name="id" value="{{$distribuidor['dl_cod']}}">
						</form>
					</td>
				</tr>
				@endforeach
			</tbody>
		</table>
		{{$distribuidores->links()}}
	</div>
</div>

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
    	<form action="{{action('HomeController@agregarDistribuidor')}}" method="POST">
    		{{ csrf_field() }}
	      <div class="modal-header">
	      	<h4 class="modal-title" id="myModalLabel">Agregar Nuevo Distribuidor</h4>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	      </div>
	      <div class="modal-body">
	        <div class="form-group">
	        	<label>Nombre:</label>
	        	<input type="text" name="distribuidor" class="form-control">
	        </div>
	      </div>
	      <div class="modal-footer">
	        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
	        <button type="submit" class="btn btn-primary">Save changes</button>
	      </div>
      	</form>
    </div>
  </div>
</div>
@endsection