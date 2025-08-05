<?php
include('../clases/BD.php');
include('../clases/Custodia.php');

setlocale(LC_ALL, "es_ES");
date_default_timezone_set("America/Mexico_City");

$obj_Custodia = new Custodia();

if ($_POST['dml'] == 'insert') {

  $nombre = $_POST['nombre'];
  $fecha = $_POST['fecha'];
  $comentario = $_POST['comentario'];
  $idcustodio = $_POST['idcustodio'];
  $idruta = $_POST['idruta'];
  $idcliente = $_POST['idcliente'];


  $obj_Custodia->agregarCustodia($nombre, $fecha, $comentario, $idcustodio, $idruta, $idcliente);
  echo 1;

} elseif ($_POST['dml'] == 'update') {

  $idcustodia = $_POST['id'];
  $nombre = $_POST['nombre'];
  $fecha = $_POST['fecha'];
  $comentario = $_POST['comentario'];
  $idcustodio = $_POST['idcustodio'];
  $idruta = $_POST['idruta'];
  $idcliente = $_POST['idcliente'];

  $obj_Custodia->modificarCustodia($idcustodia, $nombre, $fecha, $comentario, $idcustodio, $idruta, $idcliente);
  echo 1;

} elseif ($_POST['dml'] == 'delete') {
  $idcustodia = $_POST['id'];
  $obj_Custodia->eliminarCustodia($idcustodia);
  echo 1;
}
?>