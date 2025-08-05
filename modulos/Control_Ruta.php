<?php
include('../clases/BD.php');
include('../clases/Ruta.php');

setlocale(LC_ALL, "es_ES");
date_default_timezone_set("America/Mexico_City");

$obj_Ruta = new Ruta();

if ($_POST['dml'] == 'insert') {

  $pagocasetas = $_POST['pagocasetas'];
  $costocaseta = $_POST['costocaseta'];
  $tiempoaproximado = $_POST['tiempoaproximado'];
  $descripcion = $_POST['descripcion'];
  $idestadoinicio = $_POST['idestadoinicio'];
  $idestadofin = $_POST['idestadofin'];

  $obj_Ruta->agregarRuta($pagocasetas, $costocaseta, $tiempoaproximado, $descripcion, $idestadoinicio, $idestadofin);
  echo 1;

} elseif ($_POST['dml'] == 'update') {

  $idruta = $_POST['id'];
  $pagocasetas = $_POST['pagocasetas'];
  $costocaseta = $_POST['costocaseta'];
  $tiempoaproximado = $_POST['tiempoaproximado'];
  $descripcion = $_POST['descripcion'];
  $idestadoinicio = $_POST['idestadoinicio'];
  $idestadofin = $_POST['idestadofin'];

  $obj_Ruta->modificarRuta($idruta, $pagocasetas, $costocaseta, $tiempoaproximado, $descripcion, $idestadoinicio, $idestadofin);
  echo 1;

} elseif ($_POST['dml'] == 'delete') {
  $idruta = $_POST['id'];
  $obj_Ruta->eliminarRuta($idruta);
  echo 1;
}
?>