@extends('layouts.admin')


@section('content')
<div class="content-wrapper">
	<div class="container-fluid">
		<h4>Circuitos</h4>
		<hr>
		<button class="btn btn-primary" data-toggle="modal" data-target="#myModal">Nuevo Circuito</button>
		<br><br>
		<table class="table table-bordered table-hover">
			<thead class="text-center">
					<th>#</th>
					<th>Circuito</th>
					<th>Accion</th>
			</thead>
			<tbody>
				@foreach($circuitos as $circuito)
				<tr>
					<td class="text-center">{{$circuito['ct_id']}}</td>
					<td class="text-center">{{$circuito['ct_name']}}</td>
					<td class="text-center">
						<form action="{{action('HomeController@eliminarCircuito')}}" method="POST">
							{{ csrf_field() }}
							<button type="submit" class="btn btn-danger">Eliminar</button>
							<input type="hidden" name="id" value="{{$circuito['ct_id']}}">
						</form>
					</td>
				</tr>
				@endforeach
			</tbody>
		</table>
		{{$circuitos->links()}}
	</div>
</div>

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
    	<form action="{{action('HomeController@agregarCircuito')}}" method="POST">
    		{{ csrf_field() }}
	      <div class="modal-header">
	      	<h4 class="modal-title" id="myModalLabel">Agregar Nuevo Circuito</h4>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	      </div>
	      <div class="modal-body">
	        <div class="form-group">
	        	<label>Nombre:</label>
	        	<input type="text" name="circuito" class="form-control">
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