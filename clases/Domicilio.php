<?php
class Domicilio
{
    function agregarDomicilio($calle, $numeroexterior, $numerointerior, $codigopostal, $colonia, $idestadorepublica)
{
    $SQL_Ins_Domicilio = 
    "INSERT INTO domicilio (calle, numeroexterior, numerointerior, codigopostal, colonia, idestadorepublica)
     VALUES ('$calle', '$numeroexterior', '$numerointerior', '$codigopostal', '$colonia', $idestadorepublica)
     RETURNING iddomicilio;";

    $bd = new BD();
    $bd->abrirBD();
    $transaccion = new Transaccion($bd->conexion);
    $transaccion->enviarQuery($SQL_Ins_Domicilio);
    $resultado = $transaccion->traerObjeto(0);
    $bd->cerrarBD();

    return $resultado->iddomicilio;
}


    function eliminarDomicilio($domicilio)
    {
        $SQL_Eli_Domicilio = 
        " DELETE FROM domicilio
          WHERE iddomicilio = $domicilio;
        ";

        $bd = new BD();
        $bd->abrirBD();
        $transaccion = new Transaccion($bd->conexion);
        $transaccion->enviarQuery($SQL_Eli_Domicilio);
        $bd->cerrarBD();
    }

    function buscarTodos()
    {
        $SQL_Bus_Domicilios = 
        " SELECT iddomicilio, 
        calle, 
        numeroexterior, 
        numerointerior, 
        codigopostal, 
        colonia, 
        idestadorepublica
        FROM domicilio;";

        $bd = new BD();
        $bd->abrirBD();
        $transaccion = new Transaccion($bd->conexion);
        $transaccion->enviarQuery($SQL_Bus_Domicilios);
        $bd->cerrarBD();
        return $transaccion->traerRegistros();
    }

    function modificarDomicilio($domicilio, $calle, $numeroexterior, $numerointerior, $codigopostal, $colonia, $idestadorepublica)
    {
        $SQL_Act_Domicilio = 
        " UPDATE domicilio
          SET calle = '$calle',
            numeroexterior = '$numeroexterior',
            numerointerior = '$numerointerior',
            codigopostal = '$codigopostal',
            colonia = '$colonia',
            idestadorepublica = $idestadorepublica
            WHERE iddomicilio = $domicilio;
        ";

        $bd = new BD();
        $bd->abrirBD();
        $transaccion = new Transaccion($bd->conexion);
        $transaccion->enviarQuery($SQL_Act_Domicilio);
        $bd->cerrarBD();
    }

    function buscarDomicilio($intdomicilio)
    {
        $SQL_Bus_Domicilio = 
        " SELECT iddomicilio, calle, numeroexterior, numerointerior, codigopostal, colonia, idestadorepublica
          FROM domicilio
          WHERE iddomicilio = $intdomicilio;";

        $bd = new BD();
        $bd->abrirBD();
        $transaccion_1 = new Transaccion($bd->conexion);
        $transaccion_1->enviarQuery($SQL_Bus_Domicilio);
        $obj_Curso = $transaccion_1->traerObjeto(0);
        $bd->cerrarBD();

        return ($transaccion_1->traerObjeto(0));
    }
}
?>