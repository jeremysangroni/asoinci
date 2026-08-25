@extends('layouts.admin')


@section('content')
<style type="text/css">

@media (min-width: 992px) {
  .modal-lg {
    max-width: 1200px;
	}
}
</style>

<div class="content-wrapper">
    <div class="container-fluid">
		<!-- Page Header -->
		<div class="row align-items-center mb-4">
			<div class="col">
				<h4 class="mb-1 font-weight-bold">Diario x Semana</h4>
				<p class="text-muted small mb-0">Consolidado de taquilla (GBO) y admisiones detallado por cines y circuitos.</p>
			</div>
		</div>

      <div class="filters">
        <form action="exportReport" method="POST" id="exportReport">
        	{{ csrf_field() }}
	        <div class="row">
	        	<div class="col-md-3">
		          <div class="form-group">  
		          	<!-- <label><strong>Ciudad:</strong></label> -->
		            <select class="form-control" name="ciudad" id="ciudad">
		              <option value="0" selected>Ciudad</option>
		              @foreach($ciudades as $ciudad)
		              	<option value="{{$ciudad['ciudad']}}">{{$ciudad['ciudad']}}</option>
		              @endforeach
		            </select>
		          </div>
	          	</div> 
	          	<div class="col-md-3">
		          <div class="form-group">
		          	<!-- <label><strong>Circuito:</strong></label> -->
		            <select class="form-control" id="circuito" name="circuito">
		              <option value="0" selected>Circuito</option>
		              @foreach($circuits as $circuit)
		              	<option value="{{$circuit['ct_name']}}">{{$circuit['ct_name']}}</option>
		              @endforeach
		            </select>
		          </div>
		        </div>
		        <div class="col-md-3">
		          <div class="form-group">
		          	<!-- <label><strong>Pelicula:</strong></label> -->
		          	<!--
						<select class="form-control input-sm" id="pelicula" name="pelicula">
			              <option value="0" selected>Pelicula</option>
						  @foreach($peliculas as $pelicula)
			              	<option value="{{$pelicula['name_ing']}}">{{$pelicula['name_ing']}}</option>
			              @endforeach
						</select>
		          	-->
		            <select class="js-example-basic-single form-control input-sm" id="pelicula" name="pelicula">
		              <option value="0" selected>Película</option>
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
		        </div>
		        <div class="col-md-3"> 
		          <div class="form-group">
		          	<!-- <label><strong>Distribuidor:</strong></label> -->
		            <select class="form-control" id="distribuidor" name="distribuidor">
		              <option value="0" selected>Distribuidor</option>
		              @foreach($dealers as $dealer)
		              	<option value="{{$dealer['dl_name']}}">{{$dealer['dl_name']}}</option>
		              @endforeach
		            </select>
		          </div>
		        </div>
		        <div class="col-md-2"> 
		          <div class="form-group">
		          	<!-- <label><strong>Tipo de Pantalla:</strong></label> -->
		            <select class="form-control" id="pantalla" name="pantalla">
		              <option value="0" selected>Tipo de Pantalla</option>
		              @foreach($tipopantallas as $tipopantalla)
		              	<option value="{{$tipopantalla['tp_description']}}">{{$tipopantalla['tp_description']}}</option>
		              @endforeach
		            </select>
		          </div>
		        </div>
		        <div class="col-md-2">
		          <div class="form-group">
		          	<!-- <label><strong>Semana:</strong></label> -->
		            <select class="form-control" id="semana" name="semana">
		              <option value="0" selected>Semana</option>
		              @foreach($weeks as $week)
		              	<option value="{{$week}}">{{$week}}</option>
		              @endforeach
		            </select>
		          </div> 
		        </div>
		        <div class="col-md-2">
		          <div class="form-group">
		          	<!-- <label><strong>Año:</strong></label> -->
		            <select class="form-control" id="ano" name="ano">
		              <option value="0" selected>Año</option>
		              @foreach($years as $year)
		              	<option value="{{$year}}">{{$year}}</option>
		              @endforeach
		            </select>
		          </div> 
		        </div>
		        <div class="col-md-3"> 
		          <div class="form-group">
		          	<!-- <label><strong>Fecha:</strong></label> -->
		            <input type="date" id="fecha" name="fecha" class="form-control">
		          </div>
		        </div>
		        <div class="col-md-3"> 
		          <div class="form-group">
		          	<!-- <label><strong>Ultima Semana:</strong></label> -->
		            <div class="checkbox">
					  <label>
					  	<input type="checkbox" name="ultimasemana" id="ultimasemana" checked> Destildar para filtrar por Semana , Año y/o fecha</label>
					</div>
		          </div>
		        </div>
	        </div>
	        <input type="hidden" name="cineExport" id="cineExport"> 
	        <div>   
          		<button type="button" class="btn btn-primary" id="btnFilterDiario">Filtrar <i class="fa fa-search"></i></button>
          		@if(Auth::user()->rol != 'SOLO VISTA')
          			<button type="button" class="btn btn-success" id="exportarExcel">Exportar Excel <i class="fa fa-download"></i></button>
          		@endif
          		
          		<!-- <button type="button" class="btn btn-danger" id="reset">Reset <i class="fa fa-refresh"></i></button> -->
          		<a href="https://asoinci.website/daily" class="btn btn-danger" role="button"> Reset </a>
          		
          		<span class="actualiza"><strong>{{$actualiza[0]->actualiza}} {{$actualiza[0]->diafecha}}</strong></span>
          	</div>
          	<div>
          		
          	</div>
        </form>
        <hr>
        <input type="hidden" name="token" id="token" value="{{csrf_token()}}">
      </div>
      <!-- Example DataTables Card-->
      <div class="card mb-3">
          
       <div class="card-header">
            <th>Información Mostrada - Semana Actual {{date("W")-1}} </th>
       </div>
        
        <div class="card-body" id="information">
          <div class="loader" hidden></div>
          <div class="table-responsive">
            <!--<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">-->
            <div class="text-center">{{$movimientos->links()}}</div>
            <table class="table table-bordered">
              <thead>
                <tr>
                  <th>Cines y Teatros</th>
                  <th>Total GBO: Bs. {{number_format($totalGBO, 2, ',', '.')}} USD {{number_format($totalDolar, 2, ',', '.')}}</th>
                  <th>Total ADM: {{number_format($totalAdm, 0, ',', '.')}}</th>
                  @if(Auth::user()->rol != 'SOLO VISTA')
                   <th>Exportar</th>
                  @endif 
                </tr>
              </thead>
              <tbody>
              	@foreach($movimientos as $movimiento)
	                <tr>
	                  <td>
	                  	{{$movimiento['cine']}} <font size=1>{{$movimiento['circuito']}}</font>
	                  	<button class="btn btn-primary btn-sm pull-right" data-toggle="modal" data-target="#detail" data-whatever="{{$movimiento['cine']}}"><i class="fa fa-search"></i></button>
	                  </td>
	                  <td><strong>LC</strong> {{number_format($movimiento['totalGross'], 2, ',', '.')}}</td>
	                  <td>{{number_format($movimiento['totalAdm'], 0, ',', '.')}} </td>
					@if(Auth::user()->rol != 'SOLO VISTA')
	                  <td class="text-center">
	                  	<button class="btn btn-success btn-sm exportDetail" id="{{$movimiento['cine']}}">
	                  		<i class="fa fa-download"></i>
	                  	</button>
	                  </td>
					@endif 
	                </tr>
	            @endforeach
              </tbody>
              <tfoot>
                <tr>
                  <th></th>
                  <th>Total GBO: LC {{number_format($totalGBO, 2, ',', '.')}}</th>
                  <th>Total ADM: {{number_format($totalAdm, 0, ',', '.')}}</th>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
        <div class="card-footer small text-muted">INFORMACIÓN CONFIDENCIAL  | Copyright ©2026 ASOINCI a.c. | All rights reserved | by JM</div>
      </div>

      	<!-- Modal -->
		<div id="detail" class="modal fade" role="dialog">
		  <div class="modal-dialog modal-lg">

		    <!-- Modal content-->
		    <div id="detailMovimiento">
			    <div class="modal-content">
			      <div class="modal-header">
			      	<h4 class="modal-title">Movimientos</h4>
			        <button type="button" class="close" data-dismiss="modal">&times;</button>
			      </div>
			      <div class="modal-body">
			        
			      </div>
			      <div class="modal-footer">
			        <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
			      </div>
			    </div>
		    </div>
		  </div>
		</div>

    </div>
    <!-- /.container-fluid-->
    <!-- /.content-wrapper-->
</div>

<script type="text/javascript">
	$('#detail').on('show.bs.modal', function (event) {
      var button = $(event.relatedTarget);
      var recipient = button.data('whatever'); 
      var modal = $(this);
      var ciudad = $('#ciudad').val();
      var circuito = $('#circuito').val();
      var pelicula = $('#pelicula').val();
      var distribuidor = $('#distribuidor').val();
      var pantalla = $('#pantalla').val();
      var semana = $('#semana').val();
      var fecha = $('#fecha').val();
      var ano = $('#ano').val();
      var ultimasemana = $('#ultimasemana').prop('checked');
       $.ajax(
        {
          url: "detailMovimiento",
          method:"POST",  
          data: { cine:recipient,ciudad: ciudad, circuito: circuito, distribuidor: distribuidor,pelicula: pelicula, pantalla: pantalla,semana: semana,fecha: fecha,ano: ano,ultimasemana: ultimasemana, _token: $('#token').val() },
          beforeSend: function(response){
          	$('.loader').removeAttr('hidden');
          },
          success: function(response){
            $('#detailMovimiento').html(response);
            $('.loader').attr('hidden','hidden');
          },
        });
    });

    $( ".exportDetail" ).each(function() {
	  $( this ).click(function(){
	  	$('#cineExport').val($(this).attr("id"))
	  	$('#exportReport').submit();
	  });
	});

	$('#exportarExcel').click(function(){
	  	$('#cineExport').val('')
	  	$('#exportReport').submit();
	  });
</script>
@endsection