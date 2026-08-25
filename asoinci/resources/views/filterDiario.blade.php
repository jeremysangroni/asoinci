
<div class="loader" hidden></div>
<div class="table-responsive">
<!--<table class="table table-bordered" id="dataTable" width="100%" cellspacing="0">-->
@if(count($movimientos) > 0)
  <table class="table table-bordered">
    <thead>
      <tr>
         <th>Cines y Teatros</th>
         <th>Total GBO: Bs. {{number_format($totalGBO, 2, ',', '.')}} USD {{number_format($totalDolar, 2, ',', '.')}}</th>
         <th>Total ADM: {{number_format($totalAdm, 0, ',', '.')}}</th>
      </tr>
    </thead>
    <tbody>
      
        	@foreach($movimientos as $movimiento)
              <tr>
                <td>
                	{{$movimiento->cine}}
                	<button class="btn btn-primary btn-sm pull-right" data-toggle="modal" data-target="#detail" data-whatever="{{$movimiento->cine}}"><i class="fa fa-search"></i></button>
                </td>
                <td><strong>LC</strong> {{number_format($movimiento->totalGross, 2, ',', '.')}}</td>
                <td>{{number_format($movimiento->totalAdm, 0, ',', '.')}}</td>                        
              </tr>
          @endforeach
        
        
    </tbody>
  </table>
@else
  <div class="alert alert-primary text-center"><strong>No existen datos asociados a esta busqueda</strong></div>
@endif
</div>
