<?php
include('../clases/BD.php');
include('../clases/Custodio.php');
include('../clases/Domicilio.php');

setlocale(LC_ALL, "es_ES");
date_default_timezone_set("America/Mexico_City");

$obj_Custodio = new Custodio();
$obj_Domicilio = new Domicilio();

if ($_POST['dml'] == 'insert') {

  $calle = $_POST['calle'];
  $numeroexterior = $_POST['exterior'];
  $numerointerior = $_POST['interior'];
  $codigopostal = $_POST['codigoPostal'];
  $colonia = $_POST['colonia'];
  $idestadorepublica = $_POST['estado'];

  $idDomicilio = $obj_Domicilio->agregarDomicilio($calle, $numeroexterior, $numerointerior, $codigopostal, $colonia, $idestadorepublica);

  $nombre = $_POST['nombre'];
  $apellidopaterno = $_POST['paterno'];
  $apellidomaterno = $_POST['materno'];
  $curp = $_POST['curp'];
  $rfc = $_POST['rfc'];
  $telefono = $_POST['telefono'];
  $aniosexperiencia = $_POST['aniosexperiencia'];

  $obj_Custodio->agregarCustodio($nombre, $apellidopaterno, $apellidomaterno, $curp, $rfc, $telefono, $aniosexperiencia, $idDomicilio);
  echo 1;

} elseif ($_POST['dml'] == 'update') {

  $iddomicilio = $_POST['iddomicilio'];
  $calle = $_POST['calle'];
  $numeroexterior = $_POST['exterior'];
  $numerointerior = $_POST['interior'];
  $codigopostal = $_POST['codigoPostal'];
  $colonia = $_POST['colonia'];
  $idestadorepublica = $_POST['estado'];

  $obj_Domicilio->modificarDomicilio($iddomicilio, $calle, $numeroexterior, $numerointerior, $codigopostal, $colonia, $idestadorepublica);

  $idcustodio = $_POST['id'];
  $nombre = $_POST['nombre'];
  $apellidopaterno = $_POST['paterno'];
  $apellidomaterno = $_POST['materno'];
  $curp = $_POST['curp'];
  $rfc = $_POST['rfc'];
  $telefono = $_POST['telefono'];
  $aniosexperiencia = $_POST['aniosexperiencia'];

  $obj_Custodio->modificarCustodio($idcustodio, $nombre, $apellidopaterno, $apellidomaterno, $curp, $rfc, $telefono, $aniosexperiencia, $iddomicilio);
  echo 1;

} elseif ($_POST['dml'] == 'delete') {
  $idcustodio = $_POST['id'];
  $obj_Custodio->eliminarCustodio($idcustodio);
echo 1;
}
?>