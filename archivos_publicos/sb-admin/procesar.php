<?php
     //Gestionar aquí conexión a la BD 
        $mysqli = new mysqli("sql201.epizy.com", "epiz_33502240", "bvMzZwgqSYjdDY2", "epiz_33502240_ASOINCI");
  if ($mysqli->connect_errno) {
      printf("Error al conectar: %s\n", $mysqli->connect_error);
      exit();
  }else{
     // Procesando las Fechas TXT a Mysql
        printf("Procesando la FECHA ");
	echo "<br>";
	$path = 'fecmov.txt';
	$fp = fopen($path, "r");
	$linea = fgets($fp);
	$data = explode(';',$linea);
	$ano = $data[0];
	$mes1 = $data[1];
	$mes2 = $data[2];
        $resultado1 = $mysqli->query("DELETE FROM fecmov");
        $resultado2 = $mysqli->query("INSERT INTO fecmov(year,mes_ini,mes_fin) values ($ano,$mes1,$mes2)");

     // Procesando Dia x Dia
	printf("Procesando Dia x Dia ");
	$diaxdia1 = $mysqli->query("DELETE FROM dia_x_dias WHERE YEAR(FECHA)=$ano and MONTH(FECHA) between $mes1 and $mes2");
	$fp = fopen("archivo.csv", "r");
	while ($data = fgetcsv($fp, 1000, ";")) {
		$num = count ($data);
		print "";
		echo $data[0].' -> '.$data[1];
		$m.value1 = $data[0];
		$m.value2 = $data[1];
		$m.value3 = $data[2];
		$m.value4 = $data[3];
		$m.value5 = $data[4];
		$m.value6 = $data[5];
		$m.value7 = $data[6];
		$m.value8 = $data[7];
		$m.value9 = $data[8];
		$m.value10 = $data[9];
		$m.value11 = $data[10];
		$m.value12 = $data[11];
		$m.value13 = $data[12];
		$m.value14 = $data[13];
		$m.value15 = $data[14];
		$m.value16 = $data[15];
		$m.value17 = $data[16];
		$m.value18 = $data[17];
		$m.value19 = $data[18];
		$m.value20 = $data[19];
		$m.value21 = $data[20];
		$diaxdia2 = $mysqli->query("insert into dia_x_dias(fecha, codpel, name_ing,gbo1,adm1,sc1,gbo2,adm2,sc2,gbo3,adm3,sc3,gbo4,adm4,sc4,gbotot,admtot,;
	        sctot,formato,dolar,usd) values('"+m.value1+"',;
	        '"+m.value2+"','"+m.value3+"',?m.value4,?m.value5,?m.value6,?m.value7,?m.value8,?m.value9,?m.value10,?m.value11,?m.value12,;
	        ?m.value13,?m.value14,?m.value15,?m.value16,?m.value17,?m.value18,'"+m.value19+"',?m.value20,?m.value21)");

	}

  }

    //Cerrar recursos
    fclose($f);
    $stmt->close();
    $mysqli->close();
//}
?>
