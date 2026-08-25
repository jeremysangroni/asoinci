@extends('layouts.admin')


@section('content')
<div class="content-wrapper">
	    <div class="container-fluid">
			<!-- Page Header -->
			<div class="row align-items-center mb-4">
				<div class="col">
					<h4 class="mb-1 font-weight-bold">Película Día x Día</h4>
					<p class="text-muted small mb-0">Consulta y exporta la información diaria detallada por película.</p>
				</div>
			</div>

	      <form action="exportDiaXDia" method="POST">
	      	{{ csrf_field() }}
		      <div class="filters">
	  			<div class="form-group">  
		          	<!-- <label><strong>Seleccionar Película:</strong></label> -->
		          	<select class="js-example-basic-single form-control input-sm" id="pelicula" name="pelicula">
		              <option value="0" selected>Haz click para seleccionar la película a consultar</option>
					  @foreach($peliculas as $pelicula)
		              	<option value="{{$pelicula['name_ing']}}">{{$pelicula['name_ing']}}</option>
		              @endforeach
					</select>
					<script type="text/javascript">
						$(document).ready(function() {
						    $('.js-example-basic-single').select2();
						});
					</script>
		        </div>
		        <button type="button" class="btn btn-primary" id="btnFilterDiaXDia" disabled>Buscar <i class="fa fa-search"></i></button>
		        @if(Auth::user()->rol != 'SOLO VISTA')
	          		<button type="submit" class="btn btn-success" disabled id="exportExcelButton">Exportar xls <i class="fa fa-download"></i></button>
	          	@endif
	          	
	          	<a href="https://asoinci.website/dayxday" class="btn btn-danger" role="button"> Reset </a>
	          	
	           <!-- button type="button" class="btn btn-danger" id="reset">Reset <i class="fa fa-refresh"></i></button> -->
	          	
		        <input type="hidden" name="token" id="token" value="{{csrf_token()}}">
		        <span class="actualiza"><strong>{{$actualiza[0]->actualiza}} {{$actualiza[0]->diafecha}}</strong></span>
		      </div>
	      </form>
	      <!-- Example DataTables Card-->
	      <!-- <div class="card mb-3">
	        <div class="card-header">
	          Información Mostrada
	        </div> -->
	          <div class="card-body" style="padding: 0px 0px 0px 0px;" id="information">
	          	<!-- <div class="card-body" id="information"> -->
	          <div class="loader" hidden></div>
	      	<!-- </div>  -->
	    </div>
	    <!-- /.container-fluid-->
	    <!-- /.content-wrapper-->
	</div>
	<script type="text/javascript">
		$('#pelicula').change(function(){
		$('#btnFilterDiaXDia').removeAttr('disabled');
		$('#exportExcelButton').removeAttr('disabled');
		});
	</script>
@endsection