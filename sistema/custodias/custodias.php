<?php //Sirve para empezar a escribir codigo en PHP. Funciona como etiquetas de html, con la etiqueta de cierre
  include('../../clases/BD.php');
  include('../../clases/Custodia.php');

  //Se mandan a llamar las clases como la BD y los metodos del archivo de Artículo

  $obj_Custodia = new Custodia();
  $arr_custodia = $obj_Custodia->buscarTodos();
?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="recursos/css/style.css" rel="stylesheet" type="text/css">
 
 
 
 <section id="tabla-custodias" class="mt-5 mb-5">
  <div class="container">
    <div class="row mb-5">
      <div class="col">
        <h3 class="text-center">Custodias</h3>
        <div class="d-flex justify-content-end">
          <button type="button" class="btn btn-primary mb-3" id="btn-registro-custodias"><i class="fa-solid fa-plus"></i> Agregar Custodias</button>
        </div>


        <div class="table-responsive">
          <table class="table table-striped">
              <thead class="table-light">
                <tr class="text-center align-middle">
                  <td><b>#Id</b></td>
                  <td><b>Nombre custodia</b></td>
                  <td><b>Custodio</b></td>
                  <td><b>Automovil</b></td>
                  <td><b>Ruta</b></td>
                  <td><b>Cliente</b></td>
                  <td><b>Fecha</b></td>
                  <td><b>Comentarios</b></td>
                  <td><b>Editar</b></td>
                  <td><b>Eliminar</b></td>
                  <td><b>Detalle</b></td>
                </tr>
              </thead>

              <tbody>

              	<?php foreach ($arr_custodia as $custodia) { ?>
                <tr>
	                 <td><?php echo $custodia['idcustodia']; ?></td>
	                 <td><?php echo $custodia['nombre']; ?></td>
	                 <td><?php echo $custodia['custodio']; ?></td>
	                 <td><?php echo $custodia['automovil']; ?></td>
	                 <td><?php echo $custodia['ruta']; ?></td>
	                 <td><?php echo $custodia['cliente']; ?></td>
                     <td><?php echo $custodia['fecha']; ?></td>
                     <td><?php echo $custodia['comentario']; ?></td>
                   
	                  <td class="text-center">
	                    <p ><a type="button" class="btn btn-primary btn-table" title="Actualizar" onclick="actualizarCustodia(<?php echo $custodia['idcustodia'] ?>)"><i class="fa-solid fa-pen"></i></a></p>
	                  </td>
                    <td class="text-center">
                      <p ><a type="button" class="btn btn-danger btn-table" title="Eliminar" onclick="eliminarCustodia(<?php echo $custodia['idcustodia'] ?>, '<?php echo $custodia['nombre'] ?>')"><i class="fa-solid fa-trash"></i></a></p>
                    </td>
                    <td class="text-center">
                      <p><a type="button" class="btn btn-success btn-table" title="Detalle" onclick="consultarCustodia(<?php echo $custodia['idcustodia'] ?>)"><i class="fa-solid fa-magnifying-glass"></i></a></p>
                    </td>
                </tr>
                <?php } ?>
              </tbody>
          </table>
        </div>

      </div>

    </div>
 </div>
</section>

<script src="../sistema/custodias/custodias.js"></script>