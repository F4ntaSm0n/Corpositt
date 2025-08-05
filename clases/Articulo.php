<?php
  class Articulo
  {
    function agregarArticulo($nombProd, $descripcion, $tipoMaterial, $proveedor, $fecha, $nacionalidad, $arti_comentarios, $disponibilidad)
    { //Se insertan datos en los campos
        $SQL_Ins_Articulo = 
        "INSERT INTO articulos(arti_nombre, arti_descrip, arti_id_material, arti_id_prove, arti_fecha, arti_nacionalidad, arti_comentarios, disponibilidad)
         VALUES ('$nombProd', '$descripcion', '$tipoMaterial', '$proveedor', '$fecha', '$nacionalidad', '$arti_comentarios', '$disponibilidad')";
        $bd = new BD();
        $bd->abrirBD();
        $transaccion_1 = new Transaccion($bd->conexion);
        $transaccion_1->enviarQuery($SQL_Ins_Articulo);
        $bd->cerrarBD();

    }

  //Se elimina un articulo, recibe la query
    function eliminarArticulo($articulo)
    {
      $SQL_Eli_Articulo = 
			" DELETE FROM articulos
				WHERE arti_id_articulo = $articulo;
			";
//Se inicia la instancia de la BD y se realiza una transacción, se envia una query que se definio arriba 
      $bd = new BD();
      $bd->abrirBD();
      $transaccion_1 = new Transaccion($bd->conexion);
      $transaccion_1->enviarQuery($SQL_Eli_Articulo);
      $bd->cerrarBD(); //Se cierra la BD
    }

    function buscarTodos()
	  {//Despliega los articulos 
      $SQL_Bus_Articulos = 
      "SELECT arti_id_articulo,arti_nombre, 
      arti_descrip, 
      arti_id_material, 
      arti_id_prove, 
      arti_fecha, 
      arti_nacionalidad,
      arti_comentarios,
      disponibilidad,
      mate_descrip,prove_descrip 
              FROM articulos,proveedor,material where prove_id_prove = arti_id_prove
          AND mate_id_material = arti_id_material;
		  ";

		  $bd = new BD();
		  $bd->abrirBD();
		  $transaccion_1 = new Transaccion($bd->conexion);
		  $transaccion_1->enviarQuery($SQL_Bus_Articulos);
		  $bd->cerrarBD();
		  return ($transaccion_1->traerRegistros());
    }


    function modificarArticulo($articulo,$nombProd, $descripcion, $tipoMaterial, $proveedor, $fecha, $nacionalidad, $arti_comentarios, $disponibilidad)
    {
        $SQL_Act_Articulo = 
        "UPDATE articulos
          SET arti_nombre = '$nombProd', 
          arti_descrip = '$descripcion', 
          arti_id_material = $tipoMaterial, 
          arti_id_prove = $proveedor, 
          arti_fecha = '$fecha', 
          arti_nacionalidad = '$nacionalidad',
          arti_comentarios = '$arti_comentarios',
          disponibilidad ='$disponibilidad'
          WHERE arti_id_articulo = $articulo;
        ";

        $bd = new BD();
        $bd->abrirBD();
        $transaccion_1 = new Transaccion($bd->conexion);
        $transaccion_1->enviarQuery($SQL_Act_Articulo);
        $bd->cerrarBD();
    }

    function buscarArticulo($intArticulo){

      $SQL_Bus_Articulo = 
      "SELECT arti_id_articulo,arti_nombre, 
      arti_descrip, 
      arti_id_material, 
      arti_id_prove, 
      arti_fecha, 
      arti_nacionalidad,
      arti_comentarios,
      disponibilidad, mate_descrip,prove_descrip,prove_id_prove,mate_id_material
          FROM articulos,proveedor,material where prove_id_prove = arti_id_prove
          AND mate_id_material = arti_id_material AND arti_id_articulo = $intArticulo;
      ";
  
      $bd = new BD();
      $bd->abrirBD();
      $transaccion_1 = new Transaccion($bd->conexion);
      $transaccion_1->enviarQuery($SQL_Bus_Articulo);
      $obj_Curso = $transaccion_1->traerObjeto(0);
      $bd->cerrarBD();
      return ($transaccion_1->traerObjeto(0));
    }
  }
?>