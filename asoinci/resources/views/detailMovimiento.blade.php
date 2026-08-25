<div class="modal-content">
  <div class="modal-header">
  	<h4 class="modal-title">Cine: {{$detail[0]['cine']}}</h4>
    <button type="button" class="close" data-dismiss="modal">&times;</button>
  </div>
  <div class="modal-body">
    <div class="pull-right">
		<h6><strong>Total GBO: LC {{number_format($totalGBO, 2, ',', '.')}}</strong></h6>
		<h6><strong>Total ADM: {{number_format($totalAdm, 0, ',', '.')}}</strong></h6>
	</div>
	<div class="table-responsive">
		<table class="table table-bordered table-codensed">
			<thead>
				<tr>
					<th>Fecha</th>
					<th>Sala</th>
					<th>Pelicula</th>
					<th>Formato</th>
					<th>GBO</th>
					<th>ADM</th>
				</tr>
			</thead>
			<tfoot>
				<tr>
					<th></th>
					<th></th>
					<th></th>
					<th></th>
					<th>Total GBO: LC {{number_format($totalGBO, 2, ',', '.')}}</th>
					<th>Total ADM: {{number_format($totalAdm, 0, ',', '.')}}</th>
				</tr>
			</tfoot>
			<tbody>
				@foreach($movimientos as $movimiento)
					<tr>
						<td>{{date('d-m-Y', strtotime($movimiento->fecha))}}</td>
						<td>{{$movimiento->salas}}</td>
						<td>{{$movimiento->nombre_ing}}</td>
						<td>{{$movimiento->codsc}}</td>
						<td>{{number_format($movimiento->gross, 2, ',', '.')}}</td>
						<td>{{number_format($movimiento->espectador, 0, ',', '.')}}</td>
					</tr>
				@endforeach
			</tbody>
		</table>
	</div>
  </div>
  <div class="modal-footer">
    <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
  </div>
</div>
