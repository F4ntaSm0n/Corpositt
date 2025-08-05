<?php
class Auto
{
    function agregarAutomovil($marca, $tipo, $color, $anio, $placas, $descripcionpercance, $disponibilidad, $idcustodio)
    {
        $SQL_Ins_Automovil =
        "INSERT INTO automovil(marca, tipo, color, anio, placas, descripcionpercance, disponibilidad, idcustodio)
         VALUES ('$marca', '$tipo', '$color', '$anio', '$placas', '$descripcionpercance', '$disponibilidad', $idcustodio);";

        $bd = new BD();
        $bd->abrirBD();
        $transaccion_1 = new Transaccion($bd->conexion);
        $transaccion_1->enviarQuery($SQL_Ins_Automovil);
        $bd->cerrarBD();
    }

    function eliminarAutomovil($automovil)
    {
        $SQL_Eli_Automovil = 
        "DELETE FROM automovil WHERE idautomovil = $automovil;";

         $bd = new BD();
        $bd->abrirBD();
        $transaccion_1 = new Transaccion($bd->conexion);
        $transaccion_1->enviarQuery($SQL_Eli_Automovil);
        $bd->cerrarBD(); //Se cierra la BD
    }

    function buscarTodos()
    {
        $SQL_Bus_Automoviles = 
        "SELECT a.idAutomovil, a.marca, a.tipo, a.color, a.anio, a.placas, a.descripcionpercance,
                a.disponibilidad, a.idcustodio, c.nombre, c.apellidopaterno
         FROM automovil a
         INNER JOIN custodio c ON c.idcustodio = a.idcustodio;";

        $bd = new BD();
		$bd->abrirBD();
		$transaccion_1 = new Transaccion($bd->conexion);
		$transaccion_1->enviarQuery($SQL_Bus_Automoviles);
		$bd->cerrarBD();
		return ($transaccion_1->traerRegistros());
    }

    function buscarAutomovil($idAutomovil)
    {
        $SQL_Bus_Automovil = 
        "SELECT a.idAutomovil, a.marca, a.tipo, a.color, a.anio, a.placas, a.descripcionpercance,
                a.disponibilidad, a.idCustodio, c.nombre, c.apellidoPaterno
         FROM automovil a
         INNER JOIN custodio c ON c.idCustodio = a.idCustodio
         WHERE a.idAutomovil = $idAutomovil;";

        $bd = new BD();
        $bd->abrirBD();
        $transaccion_1 = new Transaccion($bd->conexion);
        $transaccion_1->enviarQuery($SQL_Bus_Automovil);
        $obj_Curso = $transaccion_1->traerObjeto(0);
        $bd->cerrarBD();
        return ($transaccion_1->traerObjeto(0));
    }

    function modificarAutomovil($idAutomovil, $marca, $tipo, $color, $anio, $placas, $descripcionpercance, $disponibilidad, $idcustodio)
    {
        $SQL_Act_Automovil =
        "UPDATE automovil
         SET marca = '$marca',
             tipo = '$tipo',
             color = '$color',
             anio = '$anio',
             placas = '$placas',
             descripcionPercance = '$descripcionpercance',
             disponibilidad = '$disponibilidad',
             idCustodio = $idcustodio
         WHERE idAutomovil = $idAutomovil;";

        $bd = new BD();
        $bd->abrirBD();
        $transaccion_1 = new Transaccion($bd->conexion);
        $transaccion_1->enviarQuery($SQL_Act_Automovil);
        $bd->cerrarBD();
    }
}
?>