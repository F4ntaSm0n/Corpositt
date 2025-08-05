<?php //Sirve para empezar a escribir codigo en PHP. Funciona como etiquetas de html, con la etiqueta de cierre
  include('../../clases/BD.php');
  include('../../clases/Auto.php');

  //Se mandan a llamar las clases como la BD y los metodos del archivo de Artículo

  $obj_Automovil = new Auto();
  $arr_automovil = $obj_Automovil->buscarTodos();
?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="recursos/css/style.css" rel="stylesheet" type="text/css">
 
 
 
 <section id="tabla-articulos" class="mt-5 mb-5">
  <div class="container">
    <div class="row mb-5">
      <div class="col">
        <h3 class="text-center">Automoviles</h3>
        <div class="d-flex justify-content-end">
          <button type="button" class="btn btn-primary mb-3" id="btn-registro-automoviles"><i class="fa-solid fa-plus"></i> Agregar Automoviles</button>
        </div>


        <div class="table-responsive">
          <table class="table table-striped">
              <thead class="table-light">
                <tr class="text-center align-middle">
                  <td><b>#Id</b></td>
                  <td><b>Marca</b></td>
                  <td><b>Tipo</b></td>
                  <td><b>Color</b></td>
                  <td><b>Año</b></td>
                  <td><b>Placas</b></td>
                  <td><b>Descripcion de percances</b></td>
                  <td><b>Disponibilidad</b></td>
                  <td><b>Dueño</b></td>
                  <td><b>Editar</b></td>
                  <td><b>Eliminar</b></td>
                  <td><b>Detalle</b></td>
                </tr>
              </thead>

              <tbody>

              	<?php foreach ($arr_automovil as $automovil) { ?>
                <tr>
	                <td><?php echo $automovil['idautomovil']; ?></td>
                    <td><?php echo $automovil['marca']; ?></td>
                    <td><?php echo $automovil['tipo']; ?></td>
                    <td><?php echo $automovil['color']; ?></td>
                    <td><?php echo $automovil['anio']; ?></td>
                    <td><?php echo $automovil['placas']; ?></td>
                    <td><?php echo $automovil['descripcionpercance']; ?></td>
                    <td><?php echo $automovil['disponibilidad']; ?></td>
                    <td><?php echo $automovil['nombre']; ?></td>
                   
	                  <td class="text-center">
	                    <p ><a type="button" class="btn btn-primary btn-table" title="Actualizar" onclick="actualizarAutomovil(<?php echo $automovil['idautomovil'] ?>)"><i class="fa-solid fa-pen"></i></a></p>
	                  </td>
                    <td class="text-center">
                      <p ><a type="button" class="btn btn-danger btn-table" title="Eliminar" onclick="eliminarAutomovil(<?php echo $automovil['idautomovil'] ?>, '<?php echo $automovil['marca'] ?>')"><i class="fa-solid fa-trash"></i></a></p>
                    </td>
                    <td class="text-center">
                      <p><a type="button" class="btn btn-success btn-table" title="Detalle" onclick="consultarAutomovil(<?php echo $automovil['idautomovil'] ?>)"><i class="fa-solid fa-magnifying-glass"></i></a></p>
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

<script src="../sistema/automoviles/automoviles.js"></script>