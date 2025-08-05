<?php
class Ruta
{
  function agregarRuta($pagocasetas, $costocaseta, $tiempoaproximado, $descripcion, $idestadoinicio, $idestadofin)
  {
    $SQL_Ins_Ruta = 
    "INSERT INTO ruta(pagocasetas, costocaseta, tiempoaproximado, descripcion, idestadoinicio, idestadofin)
     VALUES ('$pagocasetas', $costocaseta, '$tiempoaproximado', '$descripcion', $idestadoinicio, $idestadofin)";

    $bd = new BD();
    $bd->abrirBD();
    $transaccion_1 = new Transaccion($bd->conexion);
    $transaccion_1->enviarQuery($SQL_Ins_Ruta);
    $bd->cerrarBD();
  }

  function eliminarRuta($ruta)
  {
    $SQL_Eli_Ruta = 
    "DELETE FROM ruta
     WHERE idruta = $ruta";

    $bd = new BD();
    $bd->abrirBD();
    $transaccion_1 = new Transaccion($bd->conexion);
    $transaccion_1->enviarQuery($SQL_Eli_Ruta);
    $bd->cerrarBD();
  }

  function buscarTodos()
  {
    $SQL_Bus_Rutas = 
    "SELECT r.idruta, r.pagocasetas, r.costocaseta, r.tiempoaproximado, r.descripcion, ei.nombre AS estadoinicio, ef.nombre AS estadofinal
     FROM ruta AS r INNER JOIN estadorepublica AS ei ON (r.idestadoinicio = ei.idestadorepublica) 
     INNER JOIN  estadorepublica AS ef ON (r.idestadofin = ef.idestadorepublica)";

    $bd = new BD();
    $bd->abrirBD();
    $transaccion_1 = new Transaccion($bd->conexion);
    $transaccion_1->enviarQuery($SQL_Bus_Rutas);
    $bd->cerrarBD();
    return $transaccion_1->traerRegistros();
  }

  function modificarRuta($idruta, $pagocasetas, $costocaseta, $tiempoaproximado, $descripcion, $idestadoinicio, $idestadofin)
  {
    $SQL_Act_Ruta = 
    "UPDATE ruta
     SET pagocasetas = '$pagocasetas',
         costocaseta = '$costocaseta',
         tiempoaproximado = '$tiempoaproximado',
         descripcion = '$descripcion',
         idestadoinicio = '$idestadoinicio',
         idestadofin = '$idestadofin'
     WHERE idruta = $idruta";

    $bd = new BD();
    $bd->abrirBD();
    $transaccion_1 = new Transaccion($bd->conexion);
    $transaccion_1->enviarQuery($SQL_Act_Ruta);
    $bd->cerrarBD();
  }

  function buscarRuta($idruta)
  {
    $SQL_Bus_Ruta = 
    "SELECT r.idruta, r.pagocasetas, r.costocaseta, r.tiempoaproximado, r.descripcion,
            r.idestadoinicio, r.idestadofin,
            ei.nombre AS estadoinicio, ef.nombre AS estadofinal
    FROM ruta AS r
    INNER JOIN estadorepublica AS ei ON (r.idestadoinicio = ei.idestadorepublica)
    INNER JOIN estadorepublica AS ef ON (r.idestadofin = ef.idestadorepublica)
    WHERE r.idruta = $idruta";

    $bd = new BD();
    $bd->abrirBD();
    $transaccion_1 = new Transaccion($bd->conexion);
    $transaccion_1->enviarQuery($SQL_Bus_Ruta);
    $bd->cerrarBD();
    return $transaccion_1->traerObjeto(0);
  }

}