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
    
  // Procesando CSV
     sleep(10); // dormir durante 10 segundos
	 echo "Procesando CSV ";
	    $csv1 = $mysqli->query("DELETE FROM CSV WHERE YEAR(fecha)=$ano and MONTH(fecha) between $mes1 and $mes2");
	 echo "<br>";
	    $fp = fopen("/home/asoizrjb/asoinci.website/asoinci/datacsv.csv", "r");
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

		sleep(0.05); // dormir durante 0.05 segundos
		$csv2 = $mysqli->query("insert into CSV (ciudad,fecha,circuito,cine,sala,pelicula,pantalla,idioma,funcion,gross,adm) values('{$mvalue1}',$mvalue2,'{$mvalue3}','{$mvalue4}',$mvalue5,'{$mvalue6}','{$mvalue7}','{$mvalue8}','{$mvalue9}', $mvalue10, $mvalue11)");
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