<html>
<head>
	<title>Update WebSite ASOINCI</title>
</head>

<body>
<?php

// 1. Mostrar mensaje de "Actualizando..." inmediatamente
echo "<h2 id='status'>Actualizando PELICULAS en website ASOINCI...</h2>";

// Forzar al navegador a mostrar el texto arriba antes de seguir
ob_flush();
flush();

// 2. Simular una pequeña pausa (opcional, solo para que el mensaje sea visible)
sleep(1); 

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
    sleep(0);
    // Procesando las Fechas TXT a Mysql
    echo "Procesando la FECHA ";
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

    
     // Procesando Peliculas
      echo "Procesando PELICULAS ";
      $peli1 = $mysqli->query("DELETE FROM peliculas");
      $peli2 = $mysqli->query("ALTER TABLE peliculas AUTO_INCREMENT=1");
      echo "<br>";
	  $fpeli = fopen("/home/asoizrjb/asoinci.website/asoinci/peli.csv", "r");
	 echo "<h2>¡Registros actualizado con éxito!</h2>";
	while (($data = fgetcsv($fpeli,0, ";"))!== FALSE )
	  {
	    echo "<br>";
		$num = count($data);
        $mpeli1=$data[0];   
        $mpeli2=$data[1];   
        $mpeli3=$data[2];   
        $mpeli4=$data[3];    
        $mpeli5=$data[4];   
        $mpeli6=$data[5];   
        $mpeli7=$data[6];   
        $mpeli8=$data[7];   
        $mpeli9=$data[8];   
        $mpeli10=$data[9];  
        $mpeli11=$data[10]; // df
        $mpeli12=$data[11]; // genero
        $mpeli13=$data[12]; // pais
        $mpeli14=$data[13]; // imagen
        $mpeli15=$data[14]; // wknd1
        $mpeli16=$data[15]; // wknd2
        $mpeli17=$data[16]; // wknd3
        $mpeli18=$data[17]; // wknd4
        $mpeli19=$data[18]; // wknd5
        $mpeli20=$data[19]; // wknd6
        $mpeli21=$data[20]; // wknd7
        $mpeli22=$data[21]; // wknd8
        $mpeli23=$data[22]; // wknd9
        $mpeli24=$data[23]; // wknd10
        $mpeli25=$data[24]; // wknd11
        $mpeli26=$data[25]; // wknd12
        $mpeli27=$data[26]; // wknd13
        $mpeli28=$data[27]; // wknd14
        $mpeli29=$data[28]; 
        $mpeli30=$data[29]; 
        $mpeli31=$data[30]; 
        $mpeli32=$data[31]; 
        $mpeli33=$data[32]; 
        $mpeli34=$data[33]; 
		//sleep(0.02); // dormir durante 0.02 segundos        
        $peli3 = $mysqli->query("insert into peliculas(codpel,formato,name_ing,name_esp,sello,fecha_est,cod_sc,copias,cod_dist,venezolana,df,genero,
                 pais,imagen,wknd1,wknd2,wknd3,wknd4,wknd5,wknd6,wknd7,wknd8,wknd9,wknd10,wknd11,wknd12,wknd13,wknd14,wknd15) values('{$mpeli1}','{$mpeli2}',
                 '{$mpeli3}','{$mpeli4}','{$mpeli5}',$mpeli6,'{$mpeli7}',$mpeli8,$mpeli9,'{$mpeli10}','{$mpeli11}','{$mpeli12}','{$mpeli13}','{$mpeli14}',
                 $mpeli15,$mpeli16,$mpeli17,$mpeli18,$mpeli19,$mpeli20,$mpeli21,$mpeli22,$mpeli23,$mpeli24,$mpeli25,$mpeli26,$mpeli27,$mpeli28,$mpeli29)");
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
}

?>

</body>

</html>