<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use DB;
use App\Circuito;
use App\Ciudad;
use App\Dealers;
use App\TipoPantalla;
use App\Circuits;
use App\User;
use App\Movimiento;
use App\DiaXDia;
use App\Peliculas;
use App\Actualiza;
use Carbon;
use Session;
use Redirect;
use Excel;
class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public $maxWeek;
    public $yearActual;
    public function __construct()
    
    {
        $this->middleware('auth');
        $this->maxWeek=date("W")-1;
        $this->yearActual=date("Y");
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('home');
    }

    public function daily()
    {
        if (strtoupper(trim(\Auth::user()->rol)) == 'CSV') {
            return redirect()->route('home');
        }

        $totalAdm=0;
        $totalGBO=0;
        $totalDolar=0;

        $movimientos=Movimiento::groupBy('cine')
        ->selectRaw('cine,circuito, sum(gross) as totalGross')
        ->selectRaw('sum(espectador) as totalAdm')
        ->selectRaw('sum(dolar) as totalDolar')
        ->where("week",$this->maxWeek)
        ->where("yearwk",$this->yearActual)
        ->paginate('100');

        $actualiza=Actualiza::all();

        foreach ($movimientos as $value) {
            $totalAdm += $value['totalAdm'];
            $totalGBO += $value['totalGross'];
            $totalDolar += $value['totalDolar'];
        }

        $dealers=Dealers::all();
        $ciudades=Ciudad::all();
        $tipopantallas=TipoPantalla::all();
        $circuits=Circuits::all();
        $peliculas=Peliculas::groupBy('name_ing')->get();

        for ($i=1; $i < 54; $i++) { 
            $weeks[$i]=$i;
        }

        $now = new \DateTime();
        $year = $now->format('Y');
        $topyear=$year-5;

        for ($i=$year; $i > $topyear; $i--) { 
            $years[$i]=$i;
        }

        return view('daily')
        ->with('dealers',$dealers)
        ->with('ciudades',$ciudades)
        ->with('tipopantallas',$tipopantallas)
        ->with('circuits',$circuits)
        ->with('weeks',$weeks)
        ->with('years',$years)
        ->with('movimientos',$movimientos)
        ->with('peliculas',$peliculas)
        ->with('totalAdm',$totalAdm)
        ->with('totalGBO',$totalGBO)
        ->with('totalDolar',$totalDolar)
        ->with('actualiza',$actualiza);
    }

    public function dayxday()
    {
        if (strtoupper(trim(\Auth::user()->rol)) == 'CSV') {
            return redirect()->route('home');
        }

        $peliculas=Peliculas::groupBy('name_ing')
        ->get();
        $actualiza=Actualiza::all();

        return view('dayxday')
        ->with('peliculas',$peliculas)
        ->with('actualiza',$actualiza);;
    }

    public function filterDiario(Request $request){
        if ($request->ajax()) {
            $totalAdm=0;
            $totalGBO=0;
            $totalDolar=0;            

            $array=["ciudad" => "ciudad",
                    "circuito" => "circuito",
                    "nombre_ing" => "pelicula",
                    "sello" => "distribuidor",
                    "codsc" => "pantalla",
                    "week" => "semana",
                    "fecha" => "fecha",
                    "yearwk" => "ano"];

            $query= "select cine, sum(gross) as totalGross, sum(dolar) as totalDolar, sum(espectador) as totalAdm from movimientos ";

            if($request->ultimasemana == 'true'){
                $query.=" where week = $this->maxWeek and yearwk = $this->yearActual";
            }else{
                $query.=" where 1";
            }

            foreach ($array as $key => $value) {
                if($request->$value){
                    $string=(string)$request->$value;
                    $query.=" and $key = '$string'";
                }
            }

            $query.=" group by cine order by cine asc";

            $movimientos=DB::select($query,[1]);

            foreach ($movimientos as $value) {
                $totalAdm += $value->totalAdm;
                $totalGBO += $value->totalGross;
                $totalDolar += $value->totalDolar;                
            }

            return view('filterDiario', ['movimientos' => $movimientos,
                                         'totalAdm' => $totalAdm,
                                         'totalDolar' => $totalDolar,
                                         'totalGBO' => $totalGBO])->render();  
        }
    }

    public function resetDiario(Request $request){
        if ($request->ajax()) {
            $totalAdm=0;
            $totalGBO=0;
            $totalDolar=0;            

        $movimientos=Movimiento::groupBy('cine')
        ->selectRaw('cine, sum(gross) as totalGross')
        ->selectRaw('sum(dolar) as totalDolar')        
        ->selectRaw('sum(espectador) as totalAdm')
        ->where("week",$this->maxWeek)
        ->where("yearwk",$this->yearActual)
        ->paginate('100');


        foreach ($movimientos as $value) {
            $totalAdm += $value['totalAdm'];
            $totalGBO += $value['totalGross'];
            $totalDolar += $value['totalDolar'];            
        }

            return view('filterDiario', ['movimientos' => $movimientos,
                                         'totalAdm' => $totalAdm,
                                         'totalDolar' => $totalDolar,
                                         'totalGBO' => $totalGBO])->render();  
        }
    }

    public function filterDiaXDia(Request $request){
        if ($request->ajax()) {
            
            $pelicula=Peliculas::where('name_ing',$request->pelicula)
            ->get();

            $fecha_estreno=$pelicula[0]->fecha_est;

            $movimientos=DiaXDia::orderBy('name_ing','asc')
            ->orderBy('fecha','asc')
            ->orderBy('idioma','asc')
            ->where('name_ing',$request->pelicula)
            ->where('fecha','>=',$fecha_estreno)
            ->get();

            $movimiento_fecha_est=DiaXDia::orderBy('name_ing','asc')
            ->orderBy('fecha','asc')
            ->orderBy('idioma','asc')
            ->where('name_ing',$request->pelicula)
            ->where('fecha','<',$fecha_estreno)
            ->get();

            $totalAdm=0;
            $totalGBO=0;
            $totalDolar=0;            
            $totalSC=0;
            $totalSC1=0;
            $totalSC2=0;
            $totalSC3=0;
            $totalSC4=0;
            $totalSC5=0;
            $totalAdm1=0;
            $totalAdm2=0;
            $totalAdm3=0;
            $totalAdm4=0;
            $totalAdm5=0;
            $totalGBO1=0;
            $totalGBO2=0;
            $totalGBO3=0;
            $totalGBO4=0;
            $totalGBO5=0;
            $totalGBOPreview=0;
            $totalADMPreview=0;
            $totalDolarPreview=0;

            foreach ($movimientos as $value) {
                if($value->idioma == 'TOT'){ 
                    $totalAdm += $value['admtot'];
                    $totalGBO += $value['gbotot'];
                    $totalDolar += $value['dolar'];
                    $totalSC += $value['sctot'];
                    $totalGBO1 += $value['gbo1'];
                    $totalGBO2 += $value['gbo2'];
                    $totalGBO3 += $value['gbo3'];
                    $totalGBO4 += $value['gbo4'];
                    $totalGBO5 += $value['gbo5'];                
                    $totalAdm1 += $value['adm1'];
                    $totalAdm2 += $value['adm2'];
                    $totalAdm3 += $value['adm3'];
                    $totalAdm4 += $value['adm4'];
                    $totalAdm5 += $value['adm5'];
                    $totalSC1 += $value['sc1'];
                    $totalSC2 += $value['sc2'];
                    $totalSC3 += $value['sc3'];
                    $totalSC4 += $value['sc4'];
                    $totalSC5 += $value['sc5'];
                }
            }

            foreach ($movimiento_fecha_est as $value) {
                if($value->idioma == 'TOT')
                { 
                    $totalGBOPreview += $value['gbotot'];
                    $totalDolarPreview += $value['dolar'];
                    $totalADMPreview += $value['admtot'];
                }
            }

            return view('filterDiaXDia', ['movimientos' => $movimientos,
                                          'totalAdm'    => $totalAdm,
                                          'totalGBO'    => $totalGBO,
                                          'totalDolar'  => $totalDolar,                                          
                                          'totalSC'     => $totalSC,
                                          'totalGBO1'   => $totalGBO1,
                                          'totalGBO2'   => $totalGBO2,
                                          'totalGBO3'   => $totalGBO3,
                                          'totalGBO4'   => $totalGBO4,
                                          'totalGBO5'   => $totalGBO5,                                          
                                          'totalAdm1'   => $totalAdm1,
                                          'totalAdm2'   => $totalAdm2,
                                          'totalAdm3'   => $totalAdm3,
                                          'totalAdm4'   => $totalAdm4,
                                          'totalAdm5'   => $totalAdm5,
                                          'totalSC1'    => $totalSC1,
                                          'totalSC2'    => $totalSC2,
                                          'totalSC3'    => $totalSC3,
                                          'totalSC4'    => $totalSC4,
                                          'totalSC5'    => $totalSC5,
                                          'totalGBOPreview' => $totalGBOPreview,
                                          'totalADMPreview' => $totalADMPreview,
                                          'pelicula'        => $pelicula])->render();  
        }
    }

    public function detailMovimiento(Request $request){
        if ($request->ajax()) {

            $detail=Circuito::where('cine',$request->cine)
            ->get();

            $array=["ciudad" => "ciudad",
                    "circuito" => "circuito",
                    "nombre_ing" => "pelicula",
                    "sello" => "distribuidor",
                    "codsc" => "pantalla",
                    "week" => "semana",
                    "fecha" => "fecha",
                    "yearwk" => "ano"];

            $query= "select * from movimientos where cine = '$request->cine'";

            if($request->ultimasemana == 'true'){
                $query.=" and week = $this->maxWeek and yearwk = $this->yearActual";
            }

            foreach ($array as $key => $value) {
                if($request->$value){
                    $string=(string)$request->$value;
                    $query.=" and $key = '$string'";
                }
            }

            //$query.=" group by nombre_ing, salas order by fecha asc, salas asc";
            $query.=" order by fecha asc, salas asc";

            $movimientos=DB::select($query,[1]);

            $totalAdm=0;
            $totalGBO=0;

            foreach ($movimientos as $value) {
                $totalAdm += $value->espectador;
                $totalGBO += $value->gross;
            }

            return view('detailMovimiento', ['movimientos' => $movimientos,
                                         'detail' => $detail,
                                         'totalAdm' => $totalAdm,
                                         'totalGBO' => $totalGBO])->render();  
        }
    }


    public function ciudades()
    {
        $ciudades=Ciudad::paginate('8');
        return view('ciudades')
        ->with('ciudades',$ciudades);
    }

    public function circuitos()
    {   
        $circuitos=Circuits::paginate('8');
        return view('circuitos')
        ->with('circuitos',$circuitos);
    }

    public function distribuidores()
    {
        $distribuidores=Dealers::paginate('8');
        return view('distribuidores')
        ->with('distribuidores',$distribuidores);
    }

    public function tipopantalla()
    {
        $tipopantallas=TipoPantalla::paginate('8');
        return view('tipopantalla')
        ->with('tipopantallas',$tipopantallas);
    }

    public function users()
    {
        $users=User::paginate('5');
        return view('users')
        ->with('users',$users);
    }

    public function ChangeRol(Request $request){
        $update=User::where('id',$request->user_id)
        ->update(['rol' => $request->rol]);

        if($update==1){
            Session::flash('message', 'Rol Modificiado'); 
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('users');
        }else{
            Session::flash('message', 'Error'); 
            Session::flash('alert-class', 'alert-danger');
            return redirect()->route('users');
        }
    }

    public function agregarCiudad(Request $request){
        $insert = new Ciudad;
        $insert->ciudad=$request->ciudad;
        $insert->codciu=$request->codciu;
        $insert->timestamps = false;
        $save=$insert->save();

        if($save==1){
            Session::flash('message', 'Ciudad Agregada'); 
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('ciudades');
        }else{
            Session::flash('message', 'Error'); 
            Session::flash('alert-class', 'alert-danger');
            return redirect()->route('ciudades');
        }
    }

    public function eliminarCiudad(Request $request){
        $delete=Ciudad::where('Pcodciu',$request->id)->delete();

        if($delete==1){
            Session::flash('message', 'Ciudad Eliminada'); 
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('ciudades');
        }else{
            Session::flash('message', 'Error'); 
            Session::flash('alert-class', 'alert-danger');
            return redirect()->route('ciudades');
        }
    }

    public function agregarCircuito(Request $request){
        $insert = new Circuits;
        $insert->ct_name=$request->circuito;
        $insert->timestamps = false;
        $save=$insert->save();

        if($save==1){
            Session::flash('message', 'Circuito Agregado'); 
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('circuitos');
        }else{
            Session::flash('message', 'Error'); 
            Session::flash('alert-class', 'alert-danger');
            return redirect()->route('circuitos');
        }
    }

    public function eliminarCircuito(Request $request){
        $delete=Circuits::where('ct_id',$request->id)->delete();

        if($delete==1){
            Session::flash('message', 'Circuito Eliminado'); 
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('circuitos');
        }else{
            Session::flash('message', 'Error'); 
            Session::flash('alert-class', 'alert-danger');
            return redirect()->route('circuitos');
        }
    }

    public function agregarDistribuidor(Request $request){
        $insert = new Dealers;
        $insert->dl_name=$request->distribuidor;
        $insert->timestamps = false;
        $save=$insert->save();

        if($save==1){
            Session::flash('message', 'Distribuidor Agregado'); 
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('distribuidores');
        }else{
            Session::flash('message', 'Error'); 
            Session::flash('alert-class', 'alert-danger');
            return redirect()->route('distribuidores');
        }
    }

    public function eliminarDistribuidor(Request $request){
        $delete=Dealers::where('dl_cod',$request->id)->delete();

        if($delete==1){
            Session::flash('message', 'Distribuidor Eliminado'); 
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('distribuidores');
        }else{
            Session::flash('message', 'Error'); 
            Session::flash('alert-class', 'alert-danger');
            return redirect()->route('distribuidores');
        }
    }

    public function agregarTipoPantalla(Request $request){
        $insert = new TipoPantalla;
        $insert->tp_description=$request->tipo_pantalla;
        $insert->timestamps = false;
        $save=$insert->save();

        if($save==1){
            Session::flash('message', 'Tipo de Pantalla Agregado'); 
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('tipopantalla');
        }else{
            Session::flash('message', 'Error'); 
            Session::flash('alert-class', 'alert-danger');
            return redirect()->route('tipopantalla');
        }
    }

    public function eliminarTipoPantalla(Request $request){
        $delete=TipoPantalla::where('tp_id',$request->id)->delete();

        if($delete==1){
            Session::flash('message', 'Tipo de Pantalla Eliminado'); 
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('tipopantalla');
        }else{
            Session::flash('message', 'Error'); 
            Session::flash('alert-class', 'alert-danger');
            return redirect()->route('tipopantalla');
        }
    }

    public function eliminarUsuario(Request $request){
        $delete=User::where('id',$request->id)->delete();

        if($delete==1){
            Session::flash('message', 'Usuario Eliminado'); 
            Session::flash('alert-class', 'alert-success');
            return redirect()->route('users');
        }else{
            Session::flash('message', 'Error'); 
            Session::flash('alert-class', 'alert-danger');
            return redirect()->route('users');
        }
    }

    public function exportReport(Request $request){
        if (strtoupper(trim(\Auth::user()->rol)) == 'CSV') {
            return redirect()->route('home');
        }

        $totalAdm=0;
        $totalGBO=0;

        $array=["ciudad" => "ciudad",
                    "circuito" => "circuito",
                    "nombre_ing" => "pelicula",
                    "sello" => "distribuidor",
                    "codsc" => "pantalla",
                    "week" => "semana",
                    "fecha" => "fecha",
                    "yearwk" => "ano"];

            //$query= "select *, sum(gross) as totalGross, sum(espectador) as totalAdm from movimientos ";

            if(isset($request->cineExport)){
                $nombre=$request->cineExport;
                $query= "select * from movimientos where cine = '$request->cineExport'";
            }else{
                $nombre='';
                $query= "select * from movimientos ";
            }

            if($request->ultimasemana == 'on'){
                if(isset($request->cineExport)){
                    $query.=" and week = $this->maxWeek and yearwk = $this->yearActual";
                }else{
                    $query.=" where week = $this->maxWeek and yearwk = $this->yearActual";
                }
            }else{
                $query.=" where 1";
            }

            foreach ($array as $key => $value) {
                if($request->$value){
                    $string=(string)$request->$value;
                    $query.=" and $key = '$string'";
                }
            }

            //$query.=" group by cine order by cine asc";
            $query.=" order by cine,nombre_ing,fecha asc";


        $movimientos=DB::select($query,[1]);


        foreach ($movimientos as $value) {
            $totalAdm += $value->espectador;
            $totalGBO += $value->gross;
        }

        Excel::create('Reporte Diario '.$nombre, function($excel) use($movimientos,$totalGBO,$totalAdm) {
            $excel->sheet('ExportFile', function($sheet) use($movimientos,$totalGBO,$totalAdm) {

                $sheet->setColumnFormat(array(
                    'F' => '#,##0.00',
                    'G' => '0',
                ));

                $sheet->row(1, function($row) {
                    $row->setAlignment('center');
                    $row->setFontWeight('bold');
                });

                $last=count($movimientos) + 1;

                $sheet->row(1, array(
                     'FECHA','CIRCUITO','CINE','SALA','PELICULA', 'GROSS', 'ADM'
                ));

                $sheet->row(1, function($row) {
                    $row->setBackground('#c2d975');
                    $row->setAlignment('center');
                });

                foreach ($movimientos as $key => $value) {

                    $sheet->appendRow(array(
                        $value->fecha,$value->circuito,$value->cine,$value->salas,$value->nombre_ing,
                        $value->gross,$value->espectador
                    ));
                }

                $sheet->row($last + 1, array(
                     'TOTAL','','','','', $totalGBO, $totalAdm
                ));

                $sheet->row($last + 1, function($row) {
                    $row->setBackground('#c2d975');
                    $row->setAlignment('center');
                    $row->setFontWeight('bold');
                });
            }); 
        })->download('xls');
    }

    public function exportDiaXDia(Request $request){
        if (strtoupper(trim(\Auth::user()->rol)) == 'CSV') {
            return redirect()->route('home');
        }

        $totalPreAdm=0;
        $totalPreGBO=0;
        $totalAdm=0;
        $totalGBO=0;
        $totalAdm2=0;
        $totalGBO2=0;
        $totalAdm3=0;
        $totalGBO3=0;
        $totalAdm4=0;
        $totalGBO4=0;
        $totalAdm5=0;
        $totalGBO5=0;        
        $totalGBOPreview=0;
        $totalADMPreview=0;

        $pelicula=Peliculas::where('name_ing',$request->pelicula)
            ->get();

        $fecha_estreno=$pelicula[0]->fecha_est;

        $movimientos=DiaXDia::orderBy('name_ing','asc')
        ->orderBy('fecha','asc')
        ->orderBy('idioma','asc')        
        ->where('name_ing',$request->pelicula)
        ->where('fecha','>=',$fecha_estreno)
        ->get();

        $movimiento_fecha_est=DiaXDia::orderBy('name_ing','asc')
            ->orderBy('fecha','asc')
            ->orderBy('idioma','asc')            
            ->where('name_ing',$request->pelicula)
            ->where('fecha','<',$fecha_estreno)
            ->get();
        
        foreach ($movimiento_fecha_est as $value) {
            if($value->idioma == 'TOT'){  
            $totalGBOPreview += $value['gbotot'];
            $totalADMPreview += $value['admtot'];
            }
        }

        Excel::create('Reporte DiaXDia - '.$movimientos[0]->name_ing, function($excel) use($movimientos,$totalGBO,$totalAdm,$totalGBO2,$totalAdm2,$totalGBO3,$totalAdm3,$totalGBO4,$totalAdm4,$totalGBO5,$totalAdm5,$totalPreGBO,$totalPreAdm,$totalGBOPreview,$totalADMPreview) {
           $excel->sheet('ExportFile', function($sheet) use($movimientos,$totalGBO,$totalAdm,$totalGBO2,$totalAdm2,$totalGBO3,$totalAdm3,$totalGBO4,$totalAdm4,$totalGBO5,$totalAdm5,$totalPreGBO,$totalPreAdm,$totalGBOPreview,$totalADMPreview) {

                $last=count($movimientos);
                $countDayOfWeek=0;
                $countRowActual=2;
                $actualRow=4;
                $week=0;
                $weekend=0;

                $sheet->setColumnFormat(array(
                    'B' => ' ',
                    'C' => '#,##0',
                    'D' => '#,##0.00',
                    'E' => '#,##0',
                    'F' => '#,##0.00',
                    'G' => '#,##0',
                    'H' => '#,##0.00',
                    'I' => '#,##0',
                    'J' => '#,##0.00',
                    'K' => '#,##0',
                    'L' => '#,##0.00',
                    'M' => '#,##0',
                ));

                $sheet->mergeCells('A1:G1');
                $sheet->setCellValue('A1', $movimientos[0]->name_ing);
                $sheet->row(1, function($row) {
                    $row->setAlignment('center');
                    $row->setFontWeight('bold');
                });

                $sheet->row(2, array(
                    '','Total Preview: LC',$totalGBOPreview,''
                ));

                $sheet->row(2, function($row) {
                    $row->setAlignment('center');
                    $row->setFontWeight('bold');
                });

                $sheet->row(3, array(
                    '','Total Preview: ADM',$totalADMPreview,''
                ));

                $sheet->row(3, function($row) {
                    $row->setAlignment('center');
                    $row->setFontWeight('bold');
                });

                $sheet->row(4, array(
                     'FECHA','IDIOMA','SC','2D GBO','2D ADM','3D GBO','3D ADM','4DX GBO','4DX ADM','Atmos GBO','Atmos ADM','Total GBO','Total ADM'
                ));

                $sheet->row(4, function($row) {
                    $row->setBackground('#c2d975');
                    $row->setAlignment('center');
                    $row->setFontWeight('bold');
                });

                foreach ($movimientos as $key => $value) {
                    $actualRow=$actualRow + 1;

if($value->idioma == 'TOT'){                   
                    //TOTALES PRE GENERALES
                    $totalPreAdm += $value->admtot;
                    $totalPreGBO += $value->gbotot;  
                    //TOTALES GENERALES
                    $totalAdm += $value->admtot ;
                    $totalGBO += $value->gbotot;
}

if($value->idioma <> 'TOT'){
                    $sheet->appendRow(array(
                        $value->fecha,$value->idioma,$value->sctot,$value->gbo2,$value->adm2,$value->gbo3,$value->adm3,$value->gbo4,$value->adm4,$value->gbo5,$value->adm5,$value->gbotot,$value->admtot
                    ));
}                        
                        
                    $dayOfWeek=date('N',strtotime($value->fecha));

if($value->idioma == 'TOT'){
                    $sheet->appendRow(array(
                        $value->fecha,$value->idioma,$value->sctot,$value->gbo2,$value->adm2,$value->gbo3,$value->adm3,$value->gbo4,$value->adm4,$value->gbo5,$value->adm5,$value->gbotot,$value->admtot
                    ));
                        $sheet->row($actualRow, function($row) {
                            $row->setBackground('#c2d975');
                            $row->setFontWeight('bold');                    
                  });
} 


                    if($dayOfWeek == 3 and $value->idioma == 'TOT'){
                        $week=$week + 1;
                        $countDayOfWeek=$countDayOfWeek + 1;
                        $actualRow=$actualRow+1;
                        $sheet->appendRow(array(
                            '','WeeK '.$week, 0,0,0,0,0,0,0,0,0,$totalPreGBO, $totalPreAdm
                        ));
                        $sheet->row($actualRow, function($row) {
                            $row->setBackground('#cacaca');
                            $row->setFontWeight('bold');
                        });
                        $totalPreAdm=0;
                        $totalPreGBO=0;
                    }

                    if($dayOfWeek == 7 and $value->idioma == 'TOT'){
                        $weekend=$weekend + 1;
                        $countDayOfWeek=$countDayOfWeek + 1;
                        $actualRow=$actualRow+1;
                        $sheet->appendRow(array(
                            '','Wknd '.$weekend, 0,0,0,0,0,0,0,0,0,$totalPreGBO, $totalPreAdm
                        ));
                        $sheet->row($actualRow, function($row) {
                            $row->setBackground('#cacaca');
                            $row->setFontWeight('bold');
                        });
                    }

                }

                $totalRow=$last+$countDayOfWeek+1;
                $sheet->row($totalRow + 4, array(
                     '','','','','','','','','','','','ACUM TOTAL GBO', 'ACUM TOTAL ADM'
                ));
                $sheet->row($totalRow + 5, array(
                     '','','','','','','','','','','',$totalGBO+$totalGBOPreview, $totalAdm+$totalADMPreview
                ));

                $sheet->row($totalRow + 4, function($row) {
                    $row->setBackground('#a9a9a9');
                    $row->setAlignment('center');
                    $row->setFontWeight('bold');
                });
                $sheet->row($totalRow + 5, function($row) {
                    $row->setAlignment('center');
                    $row->setFontWeight('bold');
                });
            }); 
        })->download('xls');
    }

    public function exportCSVTable(Request $request)
    {
        $this->validate($request, [
            'fecha_desde' => 'required|date',
            'fecha_hasta' => 'required|date|after_or_equal:fecha_desde',
            'format' => 'required|in:csv,xls,xlsx'
        ]);

        $desde = $request->fecha_desde;
        $hasta = $request->fecha_hasta;
        $format = $request->format;

        $data = DB::table('CSV')
            ->whereBetween('fecha', [$desde, $hasta])
            ->orderBy('fecha', 'asc')
            ->get();

        $exportData = [];
        foreach ($data as $row) {
            $exportData[] = [
                'Ciudad' => $row->ciudad,
                'Fecha' => $row->fecha,
                'Circuito' => $row->circuito,
                'Cine' => $row->cine,
                'Sala' => $row->sala,
                'Película' => $row->pelicula,
                'Pantalla' => $row->pantalla,
                'Idioma' => $row->idioma,
                'Función' => $row->funcion,
                'Gross' => $row->gross,
                'Adm' => $row->adm,
            ];
        }

        if ($request->has('download_token')) {
            setcookie('fileDownloadToken', $request->download_token, time() + 60, '/');
        }

        if ($format === 'csv') {
            config(['excel.export.csv.delimiter' => ';']);
        }

        $prefix = ($format === 'csv') ? 'Export_CSV_' : 'Export_Excel_';
        $fileName = $prefix . $desde . '_to_' . $hasta;

        return Excel::create($fileName, function($excel) use ($exportData) {
            $excel->sheet('Data', function($sheet) use ($exportData) {
                // Add header row
                $sheet->row(1, [
                    'Ciudad', 'Fecha', 'Circuito', 'Cine', 'Sala', 'Película', 'Pantalla', 'Idioma', 'Función', 'Gross', 'Adm'
                ]);
                $sheet->row(1, function($row) {
                    $row->setBackground('#c2d975');
                    $row->setAlignment('center');
                    $row->setFontWeight('bold');
                });
                
                // Add data rows
                $sheet->fromArray($exportData, null, 'A2', false, false);
            });
        })->download($format);
    }
}

