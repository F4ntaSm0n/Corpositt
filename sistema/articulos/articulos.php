<?php //Sirve para empezar a escribir codigo en PHP. Funciona como etiquetas de html, con la etiqueta de cierre
  include('../../clases/BD.php');
  include('../../clases/Articulo.php');
  //Se mandan a llamar las clases como la BD y los metodos del archivo de Artículo

  $obj_Articulo = new Articulo();
  $arr_articulo = $obj_Articulo->buscarTodos();
?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">


 <section id="tabla-articulos" class="mt-5 mb-5">
  <div class="container">
    <div class="row mb-5">
      <div class="col">
        <h3>Artículos Dentales</h3>
      </div>

      <div class="col center">
        <button type="button" class="btn btn-primary" id="btn-registro-articulo">Agregar Artículo</button>
      </div>
      
      <div class="table-responsive">
          <table class="table">
              <thead class="table-light">
                <tr>
                  <td><b>#Id</b></td>
                  <td><b>Nombre del artículo</b></td>
                  <td><b>Descripción</b></td>
                  <td><b>Tipo de material</b></td>
                  <td><b>Proveedor</b></td>
                  <td><b>Fecha de registro</b></td>
                  <td><b>Origen</b></td>
                  <td><b>Comentarios</b></td>
                  <td><b>Disponibilidad</b></td>
                  <td><b>Opciones</b></td>
                </tr>
              </thead>
              <tbody>

              	<?php foreach ($arr_articulo as $articulo) { ?>
                <tr>
	                 <td><?php echo $articulo['arti_id_articulo']; ?></td>
	                 <td><?php echo $articulo['arti_nombre']; ?></td>
	                 <td><?php echo $articulo['arti_descrip']; ?></td>
	                 <td><?php echo $articulo['mate_descrip']; ?></td>
	                 <td><?php echo $articulo['prove_descrip']; ?></td>
	                 <td><?php echo $articulo['arti_fecha']; ?></td>
	                 <td><?php echo $articulo['arti_nacionalidad']; ?></td>
                   <td><?php echo $articulo['arti_comentarios']; ?></td>
                   <td><?php echo $articulo['disponibilidad']; ?></td>
	                  <td>
	                    <p ><a type="button" class="btn btn-primary btn-table" title="Actualizar" onclick="actualizarArticulo(<?php echo $articulo['arti_id_articulo'] ?>)"><i class="fa-solid fa-pen"></i></a></p>
	                    <p ><a type="button" class="btn btn-primary btn-table" title="Eliminar" onclick="eliminarArticulo(<?php echo $articulo['arti_id_articulo'] ?>, '<?php echo $articulo['arti_nombre'] ?>')"><i class="fa-solid fa-trash"></i></a></p>
	                    <p><a type="button" class="btn btn-primary btn-table" title="Actualizar" onclick="consultarArticulo(<?php echo $articulo['arti_id_articulo'] ?>)"><i class="fa-solid fa-magnifying-glass"></i></a></p>
	                  </td>
                </tr>
                <?php } ?>
              </tbody>
          </table>
      </div>
    </div>  
  </div>
</section>
<script src="../sistema/articulos/articulos.js"></script>