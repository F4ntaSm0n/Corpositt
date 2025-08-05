<?php //Sirve para empezar a escribir codigo en PHP. Funciona como etiquetas de html, con la etiqueta de cierre
  include('../../clases/BD.php');
  include('../../clases/Ruta.php');

  //Se mandan a llamar las clases como la BD y los metodos del archivo de Artículo

  $obj_Ruta = new Ruta();
  $arr_ruta = $obj_Ruta->buscarTodos();
?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="recursos/css/style.css" rel="stylesheet" type="text/css">
 
 
 
  <section id="tabla-rutas" class="mt-5 mb-5">
  <div class="container">
    <div class="row mb-5">
      <div class="col">
        <h3 class="text-center">Rutas</h3>
        <div class="d-flex justify-content-end">
          <button type="button" class="btn btn-primary mb-3" id="btn-registro-rutas"><i class="fa-solid fa-plus"></i> Agregar Rutas</button>
        </div>


        <div class="table-responsive">
          <table class="table table-striped">
              <thead class="table-light">
                <tr class="text-center align-middle">
                  <td><b>#Id</b></td>
                  <td><b>Estado inicial</b></td>
                  <td><b>Estado final</b></td>
                  <td><b>Pago casetas</b></td>
                  <td><b>Costo casetas</b></td>
                  <td><b>Tiempo aproximado</b></td>
                  <td><b>Descripción traslado</b></td>
                </tr>
              </thead>


              <tbody>

              	<?php foreach ($arr_ruta as $ruta) { ?>
                <tr>
	                <td><?php echo $ruta['idruta']; ?></td>
                    <td><?php echo $ruta['estadoinicio']; ?></td>
                    <td><?php echo $ruta['estadofinal']; ?></td>
                    <td><?php echo $ruta['pagocasetas']; ?></td>
                    <td><?php echo $ruta['costocaseta']; ?></td>
                    <td><?php echo $ruta['tiempoaproximado']; ?></td>
                    <td><?php echo $ruta['descripcion']; ?></td>
                   
	                  <td class="text-center">
	                    <p ><a type="button" class="btn btn-primary btn-table" title="Actualizar" onclick="actualizarRuta(<?php echo $ruta['idruta'] ?>)"><i class="fa-solid fa-pen"></i></a></p>
	                  </td>
                    <td class="text-center">
                      <p ><a type="button" class="btn btn-danger btn-table" title="Eliminar" onclick="eliminarRuta(<?php echo $ruta['idruta'] ?>, '<?php echo $ruta['descripcion'] ?>')"><i class="fa-solid fa-trash"></i></a></p>
                    </td>
                    <td class="text-center">
                      <p><a type="button" class="btn btn-success btn-table" title="Detalle" onclick="consultarRuta(<?php echo $ruta['idruta'] ?>)"><i class="fa-solid fa-magnifying-glass"></i></a></p>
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

<script src="../sistema/rutas/rutas.js"></script>