<?php
// require "consulta.php";
printf("EXCEL");
$usuario = "JESUS MUJICA";
$salida = "";
$salida .= "<table>";
$salida .= "<thead> <th>ID</th> <th>Nombre</th><th>Email</th></thead>";
foreach($usuario->buscar() as $r){
    $salida .= "<tr> <td>".$r->id."</td> <td>".$r->nombre."</td><td>".$r->email."</td></tr>";
}
$salida .= "</table>";
header("Content-type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=usuarios_".time().".xls");
header("Pragma: no-cache");
header("Expires: 0");
echo $salida;