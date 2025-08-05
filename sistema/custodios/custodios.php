<?php //Sirve para empezar a escribir codigo en PHP. Funciona como etiquetas de html, con la etiqueta de cierre
  include('../../clases/BD.php');
  include('../../clases/Custodio.php');

  //Se mandan a llamar las clases como la BD y los metodos del archivo de Artículo

  $obj_Custodio = new Custodio();
  $arr_custodio = $obj_Custodio->buscarTodos();
?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="recursos/css/style.css" rel="stylesheet" type="text/css">



 <section id="tabla-custodios" class="mt-5 mb-5">
  <div class="container">
    <div class="row mb-5">
      <div class="col">
        <h3 class="text-center">Custodios</h3>
        <div class="d-flex justify-content-end">
          <button type="button" class="btn btn-primary mb-3" id="btn-registro-custodio"><i class="fa-solid fa-plus"></i> Agregar Custodios</button>
        </div>


        <div class="table-responsive">
          <table class="table table-striped">
              <thead class="table-light">
                <tr class="text-center align-middle">
                  <td><b>#Id</b></td>
                  <td><b>Nombre</b></td>
                  <td><b>Paterno</b></td>
                  <td><b>Materno</b></td>
                  <td><b>CURP</b></td>
                  <td><b>RFC</b></td>
                  <td><b>Teléfono</b></td>
                  <td><b>Calle</b></td>
                  <td><b>Número Ext.</b></td>
                  <td><b>Número Int.</b></td>
                  <td><b>Colonia</b></td>
                  <td><b>Estado</b></td>
                  <td><b>Años experiencia</b></td>
                  <td><b>Editar</b></td>
                  <td><b>Eliminar</b></td>
                  <td><b>Detalle</b></td>
                </tr>
              </thead>

              <tbody>

              	<?php foreach ($arr_custodio as $custodio) { ?>
                <tr>
	                <td><?php echo $custodio['idcustodio']; ?></td>
                    <td><?php echo $custodio['nombre']; ?></td>
                    <td><?php echo $custodio['apellidopaterno']; ?></td>
                    <td><?php echo $custodio['apellidomaterno']; ?></td>
                    <td><?php echo $custodio['curp']; ?></td>
                    <td><?php echo $custodio['rfc']; ?></td>
                    <td><?php echo $custodio['telefono']; ?></td>
                    <td><?php echo $custodio['calle']; ?></td>
                    <td><?php echo $custodio['numeroexterior']; ?></td>
                    <td><?php echo $custodio['numerointerior']; ?></td>
                    <td><?php echo $custodio['colonia']; ?></td>
                    <td><?php echo $custodio['estado']; ?></td>
                    <td><?php echo $custodio['aniosexperiencia']; ?></td>
                   
	                  <td class="text-center">
	                    <p ><a type="button" class="btn btn-primary btn-table" title="Actualizar" onclick="actualizarCustodio(<?php echo $custodio['idcustodio'] ?>)"><i class="fa-solid fa-pen"></i></a></p>
	                  </td>
                    <td class="text-center">
                      <p ><a type="button" class="btn btn-danger btn-table" title="Eliminar" onclick="eliminarCustodio(<?php echo $custodio['idcustodio'] ?>, '<?php echo $custodio['nombre'] ?>')"><i class="fa-solid fa-trash"></i></a></p>
                    </td>
                    <td class="text-center">
                      <p><a type="button" class="btn btn-success btn-table" title="Detalle" onclick="consultarCustodio(<?php echo $custodio['idcustodio'] ?>)"><i class="fa-solid fa-magnifying-glass"></i></a></p>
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


<script src="../sistema/custodios/custodios.js"></script>