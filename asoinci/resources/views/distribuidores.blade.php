@extends('layouts.admin')


@section('content')
<div class="content-wrapper">
	<div class="container-fluid">
		<!-- Page Header -->
		<div class="row align-items-center mb-4">
			<div class="col">
				<h4 class="mb-1 font-weight-bold">Distribuidores</h4>
				<p class="text-muted small mb-0">Visualiza y gestiona los distribuidores registrados en la plataforma.</p>
			</div>
			<div class="col-auto">
				<button class="btn btn-primary" data-toggle="modal" data-target="#myModal">
					<i class="fa fa-plus-circle mr-1"></i> Nuevo Distribuidor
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
								<th>Distribuidor</th>
								<th>Acción</th>
							</tr>
						</thead>
						<tbody>
							@foreach($distribuidores as $distribuidor)
							<tr>
								<td class="text-center">{{$distribuidor['dl_cod']}}</td>
								<td class="text-center">{{$distribuidor['dl_name']}}</td>
								<td class="text-center">
									<form action="{{action('HomeController@eliminarDistribuidor')}}" method="POST" style="margin: 0;">
										{{ csrf_field() }}
										<button type="submit" class="btn btn-danger btn-sm">
											<i class="fa fa-trash mr-1"></i> Eliminar
										</button>
										<input type="hidden" name="id" value="{{$distribuidor['dl_cod']}}">
									</form>
								</td>
							</tr>
							@endforeach
						</tbody>
					</table>
				</div>
			</div>
			@if($distribuidores->hasPages())
			<div class="card-footer bg-white border-top-0 d-flex justify-content-center">
				{{$distribuidores->links()}}
			</div>
			@endif
		</div>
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