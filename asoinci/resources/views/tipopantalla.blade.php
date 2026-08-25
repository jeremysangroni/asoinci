@extends('layouts.admin')


@section('content')
<div class="content-wrapper">
	<div class="container-fluid">
		<!-- Page Header -->
		<div class="row align-items-center mb-4">
			<div class="col">
				<h4 class="mb-1 font-weight-bold">Tipos de Pantalla</h4>
				<p class="text-muted small mb-0">Visualiza y gestiona los tipos de pantalla registrados en la plataforma.</p>
			</div>
			<div class="col-auto">
				<button class="btn btn-primary" data-toggle="modal" data-target="#myModal">
					<i class="fa fa-plus-circle mr-1"></i> Nuevo Tipo de Pantalla
				</button>
			</div>
		</div>

		<!-- Card Container with Table -->
		<div class="card">
			<div class="card-body p-0">
				<div class="table-responsive">
					<table class="table table-hover mb-0">
						<thead class="text-center">
							<tr>
								<th>#</th>
								<th>Tipo de Pantalla / Descripción</th>
								<th>Acción</th>
							</tr>
						</thead>
						<tbody>
							@foreach($tipopantallas as $tipopantalla)
							<tr>
								<td class="text-center">{{$tipopantalla['tp_id']}}</td>
								<td class="text-center">{{$tipopantalla['tp_description']}}</td>
								<td class="text-center">
									<form action="{{action('HomeController@eliminarTipoPantalla')}}" method="POST" style="margin: 0;">
										{{ csrf_field() }}
										<button type="submit" class="btn btn-danger btn-sm">
											<i class="fa fa-trash mr-1"></i> Eliminar
										</button>
										<input type="hidden" name="id" value="{{$tipopantalla['tp_id']}}">
									</form>
								</td>
							</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			</div>
			@if($tipopantallas->hasPages())
			<div class="card-footer bg-white border-top-0 d-flex justify-content-center">
				{{$tipopantallas->links()}}
			</div>
			@endif
		</div>
	</div>
</div>

<div class="modal fade" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
    	<form action="{{action('HomeController@agregarTipoPantalla')}}" method="POST">
    		{{ csrf_field() }}
	      <div class="modal-header">
	      	<h4 class="modal-title" id="myModalLabel">Agregar Nuevo Tipo de Pantalla</h4>
	        <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">&times;</span></button>
	      </div>
	      <div class="modal-body">
	        <div class="form-group">
	        	<label>Nombre:</label>
	        	<input type="text" name="tipo_pantalla" class="form-control">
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