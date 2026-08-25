<html>
<head>
	<title>Update WebSite ASOINCI</title>
</head>

<body>
<?php

// 1. Mostrar mensaje de "Actualizando..." inmediatamente
echo "<h2 id='status'>Actualizando el website ASOINCI...</h2>";

// Forzar al navegador a mostrar el texto arriba antes de seguir
ob_flush();
flush();

// 2. Simular una pequeña pausa (opcional, solo para que el mensaje sea visible)
sleep(1); 

	echo "ASOINCI, a.c. ";
    echo "<br>";
    echo "Actualizado la data.. ";
    echo "<br>";
    $actual1 = "Actualizando...";
    $actual2 = "Espere POR FAVOR.";
    echo date('H:i:s');
     //Gestionar aquí conexión a la BD ASOINCI
    $mysqli = new mysqli("localhost", "asoizrjb_asoinci", "%gnb*dMT#s_;", "asoizrjb_asoinci");
   
    if ($mysqli->connect_error) {
        die("Conexión fallida: " . $$mysqli->connect_error);
        }
    
     // Actualizas Inicio

    $mysqli->query("DELETE FROM `actualizas`");
    $mysqli->query("insert into actualizas(actualiza,diafecha) values('$actual1','$actual2')");
    //sleep(2);
    // Procesando las Fechas TXT a Mysql
    echo "Procesado FECHA ";
	echo "<br>";
	$resultado1 = $mysqli->query("DELETE FROM fecmov");
	$path = '/home/asoizrjb/asoinci.website/asoinci/fecmov.txt';
	$fp = fopen($path, "r");
	$linea = fgets($fp);
	$data = explode(';',$linea);
	$ano = $data[0];
	$mes1 = $data[1];
	$mes2 = $data[2];
    $resultado2 = $mysqli->query("INSERT INTO fecmov(year,mes_ini,mes_fin) values ($ano,$mes1,$mes2)");
    //sleep(2);
    echo date('H:i:s');
     // Procesando MOVIMIENTOS
        echo "Procesado MOVIMIENTOS ";
        $movi1 = $mysqli->query("DELETE FROM movimientos WHERE YEAR(FECHA)=$ano and MONTH(FECHA) between $mes1 and $mes2");
        $fpmovi = fopen("/home/asoizrjb/asoinci.website/asoinci/movi.csv", "r");
        //sleep(4); // dormir durante 5 segundos
        echo "<br>";
    while (($data = fgetcsv($fpmovi, 0, ";"))!== FALSE ) 
      {
        $mvalue1m = $data[0];  //fecha
        $mvalue2m = $data[1];  // gross
        $mvalue3m = $data[2];  // dolar
        $mvalue4m = $data[3];  // espectador
        $mvalue5m = $data[4];  // week
        $mvalue6m = $data[5];  // wknd
        $mvalue7m = $data[6];  // yearwk
        $mvalue8m = $data[7];  // meswk
        $mvalue9m = $data[8];  // codciu
        $mvalue10m = $data[9]; // codcin
        $mvalue11m = $data[10];// codpel
        $mvalue12m = $data[11];// formato
        $mvalue13m = $data[12];// ciudad
        $mvalue14m = $data[13];// circuito
        $mvalue15m = $data[14];// cine
        $mvalue16m = $data[15];// salas
        $mvalue17m = $data[16];// nombre_ing
        $mvalue18m = $data[17];// sello
        $mvalue19m = $data[18];// df
        $mvalue20m = $data[19];// codsc
        //sleep(0.05); // dormir durante 0.05 segundos
        $movi2 = $mysqli->query("INSERT INTO movimientos (fecha,gross,dolar,espectador,week,wknd,yearwk,meswk,codciu,codcin,codpel,formato,ciudad,circuito,cine,salas,nombre_ing,sello,df,codsc)
        values ($mvalue1m,'{$mvalue2m}','{$mvalue3m}','{$mvalue4m}','{$mvalue5m}','$mvalue6m','{$mvalue7m}','{$mvalue8m}','$mvalue9m','$mvalue10m',
        '$mvalue11m','$mvalue12m','$mvalue13m','$mvalue14m','$mvalue15m','{$mvalue16m}','$mvalue17m','$mvalue18m','$mvalue19m','$mvalue20m')");  
      }
    
    echo date('H:i:s');
    
     // Procesando Dia x Dia
	 echo "Procesado Dia x Dia ";
	    $diaxdia1 = $mysqli->query("DELETE FROM dia_x_dias WHERE YEAR(FECHA)=$ano and MONTH(FECHA) between $mes1 and $mes2");
	 echo "<br>";
	    $fp = fopen("/home/asoizrjb/asoinci.website/asoinci/diaxdia.csv", "r");
	 echo "<h2>¡Registros actualizado con éxito!</h2>";
	while (($data = fgetcsv($fp, 0, ";"))!== FALSE )
	  {
		echo "<br>";
		$mvalue1 = $data[0];
		$mvalue2 = $data[1];
		$mvalue3 = $data[2];
		$mvalue4 = $data[3];
		$mvalue5 = $data[4];
		$mvalue6 = $data[5];
		$mvalue7 = $data[6];
		$mvalue8 = $data[7];
		$mvalue9 = $data[8];
		$mvalue10 = $data[9];
		$mvalue11 = $data[10];
		$mvalue12 = $data[11];
		$mvalue13 = $data[12];
		$mvalue14 = $data[13];
		$mvalue15 = $data[14];
		$mvalue16 = $data[15];
		$mvalue17 = $data[16];
		$mvalue18 = $data[17];
		$mvalue19 = $data[18];
		$mvalue20 = $data[19];
		$mvalue21 = $data[20];
		$mvalue22 = $data[21];
		$mvalue23 = $data[22];
		$mvalue24 = $data[23];
		$mvalue25 = $data[24];
		$mvalue26 = $data[25]; 
        $mvalue27 = $data[26];
        $mvalue28 = $data[27];
        $mvalue29 = $data[28];
        $mvalue30 = $data[29];
        $mvalue31 = $data[30];
        $mvalue32 = $data[31];
		//sleep(0.05); // dormir durante 0.05 segundos
		$diaxdia2 = $mysqli->query("insert into dia_x_dias (fecha, codpel, name_ing,gbo1,adm1,sc1,gbo2,adm2,sc2,gbo3,adm3,sc3,gbo4,adm4,sc4,gbo5,adm5,sc5,gbotot,admtot,
	        sctot,formato,dolar,usd,idioma,codidioma,scin1,scin2,scin3,scin4,scin5,scintot) values($mvalue1,'{$mvalue2}','{$mvalue3}',$mvalue4,$mvalue5,$mvalue6,$mvalue7,$mvalue8,$mvalue9,$mvalue10,$mvalue11,$mvalue12,
	        $mvalue13,$mvalue14,$mvalue15,$mvalue16,$mvalue17,$mvalue18,$mvalue19,$mvalue20,$mvalue21,'{$mvalue22}',$mvalue23,$mvalue24,'{$mvalue25}',$mvalue26,'{$mvalue27}','{$mvalue28}','{$mvalue29}','{$mvalue30}','{$mvalue31}','{$mvalue32}')");

	  }    


    // Actualizas Inicio
    $actual4 = "Actualizado->";
    $actual5 = date("d-m-Y H:i:s");
    $mysqli->query("DELETE FROM `actualizas`");
    $mysqli->query("insert into actualizas(actualiza,diafecha) values('$actual4','$actual5')");
    
    //Cerrar recursos
    fclose($fp);
    fclose($fpeli);
    fclose($fpmovi);
    $stmt->close();
    $mysqli->close();



?>

</body>

</html>