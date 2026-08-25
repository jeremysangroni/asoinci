<html>
<head>
	<title>Update WebSite ASOINCI</title>
</head>

<body>
<?php

	echo "ASOINCI, a.c. ";
    echo "<br>";
    echo "Actualizando data.. ";
    echo "<br>";
    $actual1 = "Actualizando...";
    $actual2 = "Espere POR FAVOR.";
    
     //Gestionar aquí conexión a la BD ASOINCI
        $mysqli = new mysqli("localhost", "asoizrjb_asoinci", "%gnb*dMT#s_;", "asoizrjb_asoinci");
    if ($mysqli->connect_errno) {
            printf("Error al conectar: %s\n", $mysqli->connect_error);
            exit();
    }else{
      
     // Actualizas Inicio
    $mysqli->query("DELETE FROM `actualizas`");
    $mysqli->query("insert into actualizas(actualiza,diafecha) values('$actual1','$actual2')");
    sleep(2);
    // Procesando las Fechas TXT a Mysql
    echo "Procesando la FECHA ";
	echo "<br>";
	$resultado1 = $mysqli->query("DELETE FROM fecmov");
	$path = '/home/asoizrjb/asoinci.website/asoinci/fecmov.txt';
	$fp = fopen($path, "r");
	//printf($fp);
	$linea = fgets($fp);
	$data = explode(';',$linea);
	$ano = $data[0];
	$mes1 = $data[1];
	$mes2 = $data[2];
    $resultado2 = $mysqli->query("INSERT INTO fecmov(year,mes_ini,mes_fin) values ($ano,$mes1,$mes2)");
    sleep(2);
    
  // Procesando Dia x Dia
     sleep(20); // dormir durante 20 segundos
	 echo "Procesando Dia x Dia ";
	    $diaxdia1 = $mysqli->query("DELETE FROM dia_x_dias WHERE YEAR(FECHA)=$ano and MONTH(FECHA) between $mes1 and $mes2");
	 echo "<br>";
	    $fp = fopen("/home/asoizrjb/asoinci.website/asoinci/diaxdia.csv", "r");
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
		sleep(0.05); // dormir durante 0.05 segundos
		$diaxdia2 = $mysqli->query("insert into dia_x_dias (fecha, codpel, name_ing,gbo1,adm1,sc1,gbo2,adm2,sc2,gbo3,adm3,sc3,gbo4,adm4,sc4,gbo5,adm5,sc5,gbotot,admtot,
	        sctot,formato,dolar,usd,idioma,codidioma,scin1,scin2,scin3,scin4,scin5,scintot) values($mvalue1,'{$mvalue2}','{$mvalue3}',$mvalue4,$mvalue5,$mvalue6,$mvalue7,$mvalue8,$mvalue9,$mvalue10,$mvalue11,$mvalue12,
	        $mvalue13,$mvalue14,$mvalue15,$mvalue16,$mvalue17,$mvalue18,$mvalue19,$mvalue20,$mvalue21,'{$mvalue22}',$mvalue23,$mvalue24,'{$mvalue25}',$mvalue26,'{$mvalue27}','{$mvalue28}','{$mvalue29}','{$mvalue30}','{$mvalue31}','{$mvalue32}')");
	}

  }
  
  
    // Actualizas Inicio
    sleep(2);
    $actual4 = "Actualizado->";
    $actual5 = date("d-m-Y H:i:s");
    $mysqli->query("DELETE FROM `actualizas`");
    $mysqli->query("insert into actualizas(actualiza,diafecha) values('$actual4','$actual5')");
      echo "<br>";
    printf($actual5);
      echo "<br>";
    echo "TRASPASO COMPLETADO...";
    //Cerrar recursos
    fclose($fp);
    fclose($fpeli);
    fclose($fpmovi);
    $stmt->close();
    $mysqli->close();
//}

?>

</body>

</html>