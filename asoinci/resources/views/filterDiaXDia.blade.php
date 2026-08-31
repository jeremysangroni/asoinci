<div class="card-body" style="padding: 0px 0px 0px 0px;">
   <div class="loader" hidden></div> 
  <div class="pull-left">
    <h6><strong>Original: </strong> {{$pelicula[0]['name_ing']}}</h6>
    <h6><strong>Español : </strong> {{$pelicula[0]['name_esp']}}</h6>
    <h6><strong>Estreno : </strong>  {{date('d-m-Y', strtotime($pelicula[0]['fecha_est']))}} </h6>
    <h6><strong>Distribuidor: </strong> {{$pelicula[0]['sello']}} <strong>  Censura: </strong> {{$pelicula[0]['df']}}</h6>
  </div>
  <div class="pull-left text-center">
   <img src="{{$pelicula[0]['imagen']}}" style="max-width: 100px; max-height: 100px; margin-left: 20px; margin-right: 20px;">
   </div>
<div class="pull-left">
    <h6><strong> Género: </strong> {{$pelicula[0]['genero']}}</h6>
    <h6><strong> País: </strong> {{$pelicula[0]['pais']}}</h6>
</div> 
  <div class="pull-right text-right">
      @if($totalGBOPreview > 0)
        <h6><strong>Total Preview: LC </strong>{{number_format($totalGBOPreview, 2, ',', '.')}} - <strong>ADM: </strong> {{number_format($totalADMPreview, 0, ',', '.')}}</h6>
      @endif
      
      <h6><strong>Total GBO: LC </strong> {{number_format($totalGBO, 2, ',', '.')}} - <strong>ADM: </strong>{{number_format($totalAdm, 0, ',', '.')}}</h6>
      <h6><strong>Total Acumulado: LC </strong>
        {{number_format($totalGBO + $totalGBOPreview, 2, ',','.')}} - <strong>ADM: </strong> 
        {{number_format($totalAdm + $totalADMPreview, 0, ',','.')}}
      </h6>
    </div>
  <div class="clearfix mb-3"></div>
  <div class="table-responsive">
    <table class="table table-hover table-bordered">
      <thead>
        <tr  class="thursday"> 
          <!-- <th class="text-center"><font size=2>Dia</font></th> -->
          <th class="text-center"><font size=3>_FECHA_  d-m-y</font></th>
          <th class="text-center"><font size=3>Idi</font></th>
          <th class="text-center"><font size=3>TOTAL GBO</font></th>
          <th class="text-center"><font size=3>TOTAL ADM</font></th>
          <th class="text-center"><font size=3>TOTAL Ci/SC</font></th>          
          <th class="text-center"><font size=3 style="color:#A0522D;">2D GBO</font></th>
          <th class="text-center"><font size=3 style="color:#A0522D;">2D ADM</font></th>
          <th class="text-center"><font size=3 style="color:#A0522D;">2D Ci/SC</font></th>
          <th class="text-center"><font size=3 style="color:#C71585;">3D GBO</font></th>
          <th class="text-center"><font size=3 style="color:#C71585;">3D ADM</font></th>
          <th class="text-center"><font size=3 style="color:#C71585;">3D Ci/SC</font></th>
          <th class="text-center"><font size=3 style="color:#0000FF;">4DX GBO</font></th>
          <th class="text-center"><font size=3 style="color:#0000FF;">4DX ADM</font></th>
          <th class="text-center"><font size=3 style="color:#0000FF;">4DX Ci/SC</font></th>
          <th class="text-center"><font size=3 style="color:#195511;">Atms GBO</font></th>
          <th class="text-center"><font size=3 style="color:#195511;">Atms ADM</font></th>
          <th class="text-center"><font size=3 style="color:#195511;">Atms Ci/SC</font></th>
        </tr>
      </thead>
      <tbody>
        @php
          $totalPreGBO=0;
          $totalPreGBO1=0;
          $totalPreGBO2=0;
          $totalPreGBO3=0;
          $totalPreGBO4=0;
          $totalPreGBO5=0;          
          $totalPreAdm=0;
          $totalPreAdm1=0;
          $totalPreAdm2=0;
          $totalPreAdm3=0;
          $totalPreAdm4=0;
          $totalPreAdm5=0;
          $countWeekend=0;
          $countWeek=0;
        @endphp
        
      	@foreach($movimientos as $movimiento)
      	 
      	 <!-- @php
           $fecha_actual = date('d-m-Y', strtotime($movimiento['fecha']));
         @endphp -->
        
            @php
              IF ($movimiento->idioma == 'TOT' )
              {
              $totalPreAdm  = $totalPreAdm  + $movimiento->admtot;
              $totalPreAdm1 = $totalPreAdm1 + $movimiento->adm1;
              $totalPreAdm2 = $totalPreAdm2 + $movimiento->adm2;
              $totalPreAdm3 = $totalPreAdm3 + $movimiento->adm3;
              $totalPreAdm4 = $totalPreAdm4 + $movimiento->adm4;
              $totalPreAdm5 = $totalPreAdm5 + $movimiento->adm5;
              $totalPreGBO  = $totalPreGBO  + $movimiento->gbotot;
              $totalPreGBO1 = $totalPreGBO1 + $movimiento->gbo1;
              $totalPreGBO2 = $totalPreGBO2 + $movimiento->gbo2;
              $totalPreGBO3 = $totalPreGBO3 + $movimiento->gbo3;
              $totalPreGBO4 = $totalPreGBO4 + $movimiento->gbo4;
              $totalPreGBO5 = $totalPreGBO5 + $movimiento->gbo5;
              }
            @endphp

            <tr>
            <!-- @if($movimiento->idioma == 'TOT')
                 <td class="p-3 mb-2 bg-success text-white"><font size=1>{{date('D', strtotime($movimiento['fecha']))}}</font></td>
            @else
                 <td class="text-center"><font size=1>{{date('D', strtotime($movimiento['fecha']))}}</font></td>
            @endif
            @if($totalGBOPreview > 0)
                <h6><strong>Total Preview: LC </strong>{{number_format($totalGBOPreview, 2, ',', '.')}} - <strong>ADM: </strong> {{number_format($totalADMPreview, 0, ',', '.')}}</h6>
            @endif -->
            
            @if($movimiento->idioma == 'TOT')
                 <td class="p-3 mb-2 bg-success text-white text-center"><font size=2>{{date('d-m-y', strtotime($movimiento['fecha']))}}</font></td> 
            @else
                 <td class="text-center"><font size=2>{{date('d-m-y', strtotime($movimiento['fecha']))}}</font></td>
            @endif 
            @if($movimiento->idioma == 'TOT')
                 <td class="p-3 mb-2 bg-success text-white"><font size=1>{{$movimiento['idioma']}}</font></td> 
            @else
                 <td class="text-center"><font size=1>{{$movimiento['idioma']}}</font></td> 
            @endif 
            
                        
            @if($movimiento->idioma == 'TOT') 
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=2>{{number_format($movimiento['gbotot'], 2, ',', '.')}}</font></td> 
            @else
              <td class="p-3 mb-2 bg-secondary text-white text-right"><font size=2>{{number_format($movimiento['gbotot'], 2, ',', '.')}}</font></td> 
            @endif
            @if($movimiento->idioma == 'TOT')
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=2>{{number_format($movimiento['admtot'], 0, ',', '.')}}</font></td>
            @else              
              <td class="p-3 mb-2 bg-secondary text-white text-right"><font size=2>{{number_format($movimiento['admtot'], 0, ',', '.')}}</font></td>
            @endif
            @if($movimiento->idioma == 'TOT')
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=1>{{$movimiento['scintot']}}-{{$movimiento['sctot']}}</font></td> 
            @else              
              <td class="p-3 mb-2 bg-secondary text-white text-right"><font size=1>{{$movimiento['scintot']}}-{{$movimiento['sctot']}}</font></td> 
            @endif
            
            
            
            
            @if($movimiento->idioma == 'TOT')
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=2>{{number_format($movimiento['gbo2'], 2, ',', '.')}}</font></td> 
            @else
              <td class="text-right"><font size=2 style="color:#A0522D;">{{number_format($movimiento['gbo2'], 2, ',', '.')}}</font></td> 
            @endif 
            @if($movimiento->idioma == 'TOT')
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=2>{{number_format($movimiento['adm2'], 0, ',', '.')}}</font></td>        
            @else
              <td class="text-right"><font size=2 style="color:#A0522D;">{{number_format($movimiento['adm2'], 0, ',', '.')}}</font></td>
            @endif            
            @if($movimiento->idioma == 'TOT')
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=1>{{$movimiento['scin2']}}-{{$movimiento['sc2']}}</font></td>
            @else
              <td class="text-right"><font size=1 style="color:#A0522D;">{{$movimiento['scin2']}}-{{$movimiento['sc2']}}</font></td>
            @endif 
            @if($movimiento->idioma == 'TOT')
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=2>{{number_format($movimiento['gbo3'], 2, ',', '.')}}</font></td> 
            @else 
              <td class="text-right"><font size=2 style="color:#C71585;">{{number_format($movimiento['gbo3'], 2, ',', '.')}}</font></td> 
            @endif
            @if($movimiento->idioma == 'TOT')            
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=2>{{number_format($movimiento['adm3'], 0, ',', '.')}}</font></td>
            @else  
              <td class="text-right"><font size=2 style="color:#C71585;">{{number_format($movimiento['adm3'], 0, ',', '.')}}</font></td>
            @endif  
            @if($movimiento->idioma == 'TOT')   
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=1>{{$movimiento['scin3']}}-{{$movimiento['sc3']}}</font></td>
            @else  
              <td class="text-right"><font size=1 style="color:#C71585;">{{$movimiento['scin3']}}-{{$movimiento['sc3']}}</font></td>
            @endif
            @if($movimiento->idioma == 'TOT')  
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=2>{{number_format($movimiento['gbo4'], 2, ',', '.')}}</font></td> 
            @else
              <td class="text-right"><font size=2 style="color:#0000FF;">{{number_format($movimiento['gbo4'], 2, ',', '.')}}</font></td> 
            @endif
            @if($movimiento->idioma == 'TOT') 
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=2>{{number_format($movimiento['adm4'], 0, ',', '.')}}</font></td>
            @else
              <td class="text-right"><font size=2 style="color:#0000FF;">{{number_format($movimiento['adm4'], 0, ',', '.')}}</font></td>
            @endif
            @if($movimiento->idioma == 'TOT')
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=1>{{$movimiento['scin4']}}-{{$movimiento['sc4']}}</font></td>
            @else 
              <td class="text-right"><font size=1 style="color:#0000FF;">{{$movimiento['scin4']}}-{{$movimiento['sc4']}}</font></td>
            @endif  
            @if($movimiento->idioma == 'TOT')
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=2>{{number_format($movimiento['gbo5'], 2, ',', '.')}}</font></td> 
            @else
              <td class="text-right"><font size=2 style="color:#195511;">{{number_format($movimiento['gbo5'], 2, ',', '.')}}</font></td>
            @endif
            @if($movimiento->idioma == 'TOT')
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=2>{{number_format($movimiento['adm5'], 0, ',', '.')}}</font></td>
            @else
              <td class="text-right"><font size=2 style="color:#195511;">{{number_format($movimiento['adm5'], 0, ',', '.')}}</font></td>
            @endif
            @if($movimiento->idioma == 'TOT')            
              <td class="p-3 mb-2 bg-success text-white text-right"><font size=1>{{$movimiento['scin5']}}-{{$movimiento['sc5']}}</font></td>              
            @else              
              <td class="text-right"><font size=1 style="color:#195511;">{{$movimiento['scin5']}}-{{$movimiento['sc5']}}</font></td>              
            @endif

            </tr>
            
            <!-- @if(date('d-m-Y',strtotime($movimiento->fecha)) <> $fecha_actual)
                 echo "entro"
            @endif -->
            
            @if(date('N',strtotime($movimiento->fecha)) == 3 and $movimiento->idioma == 'TOT')
              @php
                $countWeekend=$countWeekend + 1;
              @endphp
              <tr class="thursday">
                <!-- <td class="text-right"><font size=1>  </font></td>  -->
                <td class="text-center"><strong><font size=1>WeeK {{$countWeekend}}</font></strong></td>
                <!-- <td>{{number_format($totalPreGBO1, 2, ',', '.')}}</td>
                <td>{{number_format($totalPreAdm1, 0, ',', '.')}}</td>
                <td>{{number_format(0, 0, ',', '.')}}</td> -->
                <td class="text-right"><font size=1> </font></td> 
                <td class="text-right"><font size=2><strong>{{number_format($totalPreGBO, 2, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreAdm, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format(0, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreGBO2, 2, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreAdm2, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format(0, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreGBO3, 2, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreAdm3, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format(0, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreGBO4, 2, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreAdm4, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format(0, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreGBO5, 2, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreAdm5, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format(0, 0, ',', '.')}}</font></td></strong> 
              </tr>
              @php
                $totalPreGBO=0;
                $totalPreGBO1=0;
                $totalPreGBO2=0;
                $totalPreGBO3=0;
                $totalPreGBO4=0;
                $totalPreGBO5=0;
                $totalPreAdm=0;
                $totalPreAdm1=0;
                $totalPreAdm2=0;
                $totalPreAdm3=0;
                $totalPreAdm4=0;
                $totalPreAdm5=0;
              @endphp
            @endif
            
            @if(date('N',strtotime($movimiento->fecha)) == 7 and $movimiento->idioma == 'TOT')
              @php
                $countWeek=$countWeekend + 1;
                $rank="wknd".(string)$countWeek;
              @endphp
              <tr class="sunday">
                <td class="text-center"><font size=1> <strong>Wknd{{$countWeek}}</strong></font>
                <font size=1> Pos <strong> {{$pelicula[0][$rank]}}</strong></font></td>
                <td class="text-right"><font size=1> </font></td> 
                <td class="text-right"><font size=2><strong>{{number_format($totalPreGBO, 2, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreAdm, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format(0, 0, ',', '.')}}</font></td></strong>
                
                <td class="text-right"><font size=2><strong>{{number_format($totalPreGBO2, 2, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreAdm2, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format(0, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreGBO3, 2, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreAdm3, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format(0, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreGBO4, 2, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreAdm4, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format(0, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreGBO5, 2, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format($totalPreAdm5, 0, ',', '.')}}</font></td></strong>
                <td class="text-right"><font size=2><strong>{{number_format(0, 0, ',', '.')}}</font></td></strong>                

              </tr>
            @endif
        @endforeach
      </tbody>
      <tfoot>
        <tr class="thursday">
          <th><font size=2>TOTAL ACUM</th>
          <td class="text-right"><font size=1> </font></td> 
          <th class="text-right"><font size=2>{{number_format($totalGBO, 2, ',', '.')}}</font></th>
          <th class="text-right"><font size=2>{{number_format($totalAdm, 0, ',', '.')}}</font><th>
          <th class="text-right"><font size=2>{{number_format($totalGBO2, 2, ',', '.')}}</font></th>
          <th class="text-right"><font size=2>{{number_format($totalAdm2, 0, ',', '.')}}</font><th>
          <th class="text-right"><font size=2>{{number_format($totalGBO3, 2, ',', '.')}}</font></th>
          <th class="text-right"><font size=2>{{number_format($totalAdm3, 0, ',', '.')}}</font><th>
          <th class="text-right"><font size=2>{{number_format($totalGBO4, 2, ',', '.')}}</font></th>
          <th class="text-right"><font size=2>{{number_format($totalAdm4, 0, ',', '.')}}</font><th>
          <th class="text-right"><font size=2>{{number_format($totalGBO5, 2, ',', '.')}}</font></th>
          <th class="text-right"><font size=2>{{number_format($totalAdm5, 0, ',', '.')}}</font><th>              

          <!-- <th>TOTAL ACUM</th> -->
        </tr>
      </tfoot>
    </table>
  </div>
</div>