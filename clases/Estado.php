<?php
  class Estado
  {
    function buscarTodos(){
      $SQL_Bus_Estado = 
      "SELECT * FROM estadorepublica ORDER BY nombre asc";

		  $bd = new BD();
		  $bd->abrirBD();
		  $transaccion_1 = new Transaccion($bd->conexion);
		  $transaccion_1->enviarQuery($SQL_Bus_Estado);
		  $bd->cerrarBD();
		  return ($transaccion_1->traerRegistros());
    }


}
?>