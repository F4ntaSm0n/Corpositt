<?php
class Custodia
{
    function agregarCustodia($nombre, $fecha, $comentario, $idcustodio, $idruta, $idcliente)
    {
        $SQL_Ins_Custodia =
        "INSERT INTO custodia(nombre, fecha, comentario, idcustodio, idruta, idcliente)
         VALUES ('$nombre', '$fecha', '$comentario', $idcustodio, $idruta, $idcliente);";

        $bd = new BD();
        $bd->abrirBD();
        $transaccion_1 = new Transaccion($bd->conexion);
        $transaccion_1->enviarQuery($SQL_Ins_Custodia);
        $bd->cerrarBD();
    }

    function eliminarCustodia($custodia)
    {
        $SQL_Eli_Custodia = 
        "DELETE FROM custodia WHERE idcustodia = $custodia;";

         $bd = new BD();
        $bd->abrirBD();
        $transaccion_1 = new Transaccion($bd->conexion);
        $transaccion_1->enviarQuery($SQL_Eli_Custodia);
        $bd->cerrarBD(); //Se cierra la BD
    }

    function buscarTodos()
    {
        $SQL_Bus_Custodias = 
        "SELECT ca.idcustodia, ca.nombre, ca.fecha, ca.comentario, co.nombre AS custodio, r.descripcion AS ruta, c.nombre AS cliente, a.marca AS automovil
         FROM automovil AS a INNER JOIN custodio AS co ON (a.idcustodio = co.idcustodio) 
         INNER JOIN custodia AS ca ON (co.idcustodio = ca.idcustodio)
         INNER JOIN ruta AS r ON (ca.idruta = r.idruta)
         INNER JOIN cliente AS c ON (ca.idcliente = c.idcliente)";

        $bd = new BD();
		$bd->abrirBD();
		$transaccion_1 = new Transaccion($bd->conexion);
		$transaccion_1->enviarQuery($SQL_Bus_Custodias);
		$bd->cerrarBD();
		return ($transaccion_1->traerRegistros());
    }

    function buscarCustodia($idcustodia)
  {
    $SQL_Bus_Custodia = 
    "SELECT ca.idcustodia, ca.nombre, ca.fecha, ca.comentario, ca.idcustodio, ca.idruta, ca.idcliente, a.idcustodio,
        co.nombre AS custodio, r.descripcion AS ruta, c.nombre AS cliente, a.marca AS automovil
         FROM automovil AS a INNER JOIN custodio AS co ON (a.idcustodio = co.idcustodio) 
         INNER JOIN custodia AS ca ON (co.idcustodio = ca.idcustodio)
         INNER JOIN ruta AS r ON (ca.idruta = r.idruta)
         INNER JOIN cliente AS c ON (ca.idcliente = c.idcliente)
         WHERE ca.idcustodia = $idcustodia";

    $bd = new BD();
    $bd->abrirBD();
    $transaccion_1 = new Transaccion($bd->conexion);
    $transaccion_1->enviarQuery($SQL_Bus_Custodia);
    $bd->cerrarBD();
    return $transaccion_1->traerObjeto(0);
  }

    function modificarCustodia($idcustodia, $nombre, $fecha, $comentario, $idcustodio, $idruta, $idcliente)
    {
        $SQL_Act_Custodia =
        "UPDATE custodia
         SET nombre = '$nombre',
             fecha = '$fecha',
             comentario = '$comentario',
             idcustodio = $idcustodio,
             idruta = $idruta,
             idcliente = $idcliente
         WHERE idcustodia = $idcustodia;";

        $bd = new BD();
        $bd->abrirBD();
        $transaccion_1 = new Transaccion($bd->conexion);
        $transaccion_1->enviarQuery($SQL_Act_Custodia);
        $bd->cerrarBD();
    }
}
?>