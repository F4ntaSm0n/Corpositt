<?php
  class Cliente
  {

    function agregarCliente($nombre, $nombreempresa, $telefono, $correo, $comentarios)
  {
          $SQL_Ins_Clientes = 
        "INSERT INTO cliente(nombre, nombreempresa, telefono, correo, comentarios)
         VALUES ('$nombre', '$nombreempresa', '$telefono', '$correo', '$comentarios')";
        $bd = new BD();
        $bd->abrirBD();
        $transaccion_1 = new Transaccion($bd->conexion);
        $transaccion_1->enviarQuery($SQL_Ins_Clientes);
        $bd->cerrarBD();
    }

   
    function eliminarCliente($cliente)
    {
      $SQL_Eli_Articulo = 
			" DELETE FROM cliente
				WHERE idcliente = $cliente;
			";

      $bd = new BD();
      $bd->abrirBD();
      $transaccion_1 = new Transaccion($bd->conexion);
      $transaccion_1->enviarQuery($SQL_Eli_Articulo);
      $bd->cerrarBD(); 
    }

    function buscarTodos()
	  {
      $SQL_Bus_Clientes = 
      "SELECT idcliente, 
      nombre, 
      nombreempresa, 
      telefono, 
      correo, 
      comentarios
	    FROM cliente;";

		  $bd = new BD();
		  $bd->abrirBD();
		  $transaccion_1 = new Transaccion($bd->conexion);
		  $transaccion_1->enviarQuery($SQL_Bus_Clientes);
		  $bd->cerrarBD();
		  return ($transaccion_1->traerRegistros());
    }

     function modificarCliente($cliente,$nombre, $nombreempresa, $telefono, $correo, $comentarios)
    {
        $SQL_Act_Cliente = 
        "UPDATE cliente
          SET nombre = '$nombre', 
          nombreempresa = '$nombreempresa', 
          telefono = '$telefono', 
          correo = '$correo', 
          comentarios = '$comentarios'
          WHERE idcliente = $cliente;
        ";

        $bd = new BD();
        $bd->abrirBD();
        $transaccion_1 = new Transaccion($bd->conexion);
        $transaccion_1->enviarQuery($SQL_Act_Cliente);
        $bd->cerrarBD();
    }

    function buscarCliente($intCliente){

      $SQL_Bus_Clientes = 
      "SELECT idcliente, 
      nombre, 
      nombreempresa, 
      telefono, 
      correo, 
      comentarios
	    FROM cliente WHERE idcliente = $intCliente;";
  
      $bd = new BD();
      $bd->abrirBD();
      $transaccion_1 = new Transaccion($bd->conexion);
      $transaccion_1->enviarQuery($SQL_Bus_Clientes);
      $obj_Curso = $transaccion_1->traerObjeto(0);
      $bd->cerrarBD();
      return ($transaccion_1->traerObjeto(0));
    }
  }
?>