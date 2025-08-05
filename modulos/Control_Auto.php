<?php
include('../clases/BD.php');
include('../clases/Auto.php');

setlocale(LC_ALL, "es_ES");
date_default_timezone_set("America/Mexico_City");

$obj_Automovil = new Auto();

if ($_POST['dml'] == 'insert') {

  $marca = $_POST['marca'];
  $tipo = $_POST['tipo'];
  $color = $_POST['color'];
  $anio = $_POST['anio'];
  $placas = $_POST['placas'];
  $descripcionpercance = $_POST['descripcionpercance'];
  $disponibilidad = $_POST['disponibilidad'];
  $idcustodio = $_POST['idcustodio'];

  $obj_Automovil->agregarAutomovil($marca, $tipo, $color, $anio, $placas, $descripcionpercance, $disponibilidad, $idcustodio);
  echo 1;

} elseif ($_POST['dml'] == 'update') {

  $idautomovil = $_POST['id'];
  $marca = $_POST['marca'];
  $tipo = $_POST['tipo'];
  $color = $_POST['color'];
  $anio = $_POST['anio'];
  $placas = $_POST['placas'];
  $descripcionpercance = $_POST['descripcionpercance'];
  $disponibilidad = $_POST['disponibilidad'];
  $idcustodio = $_POST['idcustodio'];

  $obj_Automovil->modificarAutomovil($idautomovil, $marca, $tipo, $color, $anio, $placas, $descripcionpercance, $disponibilidad, $idcustodio);
  echo 1;

} elseif ($_POST['dml'] == 'delete') {
  $idautomovil = $_POST['id'];
  $obj_Automovil->eliminarAutomovil($idautomovil);
echo 1;
}
?>