<?php
class Custodio
{
  function agregarCustodio($nombre, $apellidopaterno, $apellidomaterno, $curp, $rfc, $telefono, $aniosexperiencia, $iddomicilio)
  {
    $SQL_Ins_Custodio = 
    "INSERT INTO custodio(nombre, apellidopaterno, apellidomaterno, curp, rfc, telefono, aniosexperiencia, iddomicilio)
     VALUES ('$nombre', '$apellidopaterno', '$apellidomaterno', '$curp', '$rfc', '$telefono', $aniosexperiencia, $iddomicilio)";

    $bd = new BD();
    $bd->abrirBD();
    $transaccion_1 = new Transaccion($bd->conexion);
    $transaccion_1->enviarQuery($SQL_Ins_Custodio);
    $bd->cerrarBD();
  }

  function eliminarCustodio($custodio)
  {
    $SQL_Eli_Custodio = 
    "DELETE FROM custodio
     WHERE idcustodio = $custodio";

    $bd = new BD();
    $bd->abrirBD();
    $transaccion_1 = new Transaccion($bd->conexion);
    $transaccion_1->enviarQuery($SQL_Eli_Custodio);
    $bd->cerrarBD();
  }

  function buscarTodos()
  {
    $SQL_Bus_Custodios = 
    "SELECT c.idcustodio, c.nombre, c.apellidopaterno, c.apellidomaterno, c.curp, c.rfc, c.telefono, c.aniosexperiencia,
            d.calle, d.numeroexterior, d.numerointerior, d.colonia, d.codigopostal, e.nombre AS estado
     FROM custodio c
     INNER JOIN domicilio d ON c.iddomicilio = d.iddomicilio
     INNER JOIN estadorepublica e ON d.idestadorepublica = e.idestadorepublica";

    $bd = new BD();
    $bd->abrirBD();
    $transaccion_1 = new Transaccion($bd->conexion);
    $transaccion_1->enviarQuery($SQL_Bus_Custodios);
    $bd->cerrarBD();
    return $transaccion_1->traerRegistros();
  }

  function modificarCustodio($idcustodio, $nombre, $apellidopaterno, $apellidomaterno, $curp, $rfc, $telefono, $aniosexperiencia, $idDomicilio)
  {
    $SQL_Act_Custodio = 
    "UPDATE custodio
     SET nombre = '$nombre',
         apellidopaterno = '$apellidopaterno',
         apellidomaterno = '$apellidomaterno',
         curp = '$curp',
         rfc = '$rfc',
         telefono = '$telefono',
         aniosexperiencia = $aniosexperiencia,
         iddomicilio = $idDomicilio
     WHERE idcustodio = $idcustodio";

    $bd = new BD();
    $bd->abrirBD();
    $transaccion_1 = new Transaccion($bd->conexion);
    $transaccion_1->enviarQuery($SQL_Act_Custodio);
    $bd->cerrarBD();
  }

  function buscarCustodio($idcustodio)
  {
    $SQL_Bus_Custodio = 
    "SELECT c.idcustodio, c.nombre, c.apellidopaterno, c.apellidomaterno, c.curp, c.rfc, c.telefono, c.aniosexperiencia,
            d.iddomicilio, d.calle, d.numeroexterior, d.numerointerior, d.colonia, d.codigopostal, d.idestadorepublica,
            e.nombre AS estado
     FROM custodio c
     INNER JOIN domicilio d ON c.iddomicilio = d.iddomicilio
     INNER JOIN estadorepublica e ON d.idestadorepublica = e.idestadorepublica
     WHERE c.idcustodio = $idcustodio";

    $bd = new BD();
    $bd->abrirBD();
    $transaccion_1 = new Transaccion($bd->conexion);
    $transaccion_1->enviarQuery($SQL_Bus_Custodio);
    $bd->cerrarBD();
    return $transaccion_1->traerObjeto(0);
 }
}