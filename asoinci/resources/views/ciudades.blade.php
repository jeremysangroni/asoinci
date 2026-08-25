@extends('layouts.admin')


@section('content')
<div class="content-wrapper">
	<div class="container-fluid">
		<h4>Ciudades</h4>
		<hr>
		<button class="btn btn-primary" data-toggle="modal" data-target="#myModal">Nueva Ciudad</button>
		<br><br>
		<table class="table table-bordered table-hover">
			<thead class="text-center">
					<th>#</th>
					<th>Ciudad</th>
					<th>Accion</th>
			</thead>
			<tbody>
				@foreach($ciudades as $ciudad)
				<tr>
					<td class="text-center">{{$ciudad['codciu']}}</td>
					<td class="text-center">{{$ciudad['ciudad']}}</td>
					<td class="text-center">
						<form action="{{action('HomeController@eliminarCiudad')}}" method="POST">
							{{ csrf_field() }}
							<button type="submit" class="btn btn-danger">Eliminar</button>
							<input type="hidden" name="id" value="{{$ciudad['Pcodciu']}}">
						</form>
					</td>
				</tr>
				@endforeach
			</tbody>
		</table>
		{{$ciudades->links()}}
	</div>
</div>

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
    	<form action="{{action('HomeController@agregarCiudad')}}" method="POST">
    		{{ csrf_field() }}
	      <div class="modal-header">
	      	<h4 class="modal-title" id="myModalLabel">Agregar Nueva Ciudad</h4>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	      </div>
	      <div class="modal-body">
	      	<div class="form-group">
	        	<label>Codigo:</label>
	        	<input type="text" name="codciu" class="form-control">
	        </div>
	        <div class="form-group">
	        	<label>Nombre:</label>
	        	<input type="text" name="ciudad" class="form-control">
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