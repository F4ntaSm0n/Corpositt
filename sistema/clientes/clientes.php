<?php 
  include('../../clases/BD.php');
  include('../../clases/Cliente.php');

  $obj_Cliente = new Cliente();
  $arr_cliente = $obj_Cliente->buscarTodos();
?>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <link href="recursos/css/style.css" rel="stylesheet" type="text/css">


 <section id="tabla-clientes" class="mt-5 mb-5">
  <div class="container">
    <div class="row mb-5">
      <div class="col">
        <h3 class="text-center">Clientes</h3>
        <div class="d-flex justify-content-end">
          <button type="button" class="btn btn-primary mb-3" id="btn-registro-clientes"><i class="fa-solid fa-plus"></i> Agregar Clientes</button>
        </div>


        <div class="table-responsive">
          <table class="table table-striped">
              <thead class="table-light">
                <tr class="text-center align-middle">
                  <td><b>#Id</b></td>
                  <td><b>Nombre</b></td>
                  <td><b>Nombre empresa</b></td>
                  <td><b>Teléfono</b></td>
                  <td><b>Correo</b></td>
                  <td><b>Comentarios</b></td>
                  <td><b>Editar</b></td>
                  <td><b>Eliminar</b></td>
                  <td><b>Detalle</b></td>
                </tr>
              </thead>

        <tbody>

              	<?php foreach ($arr_cliente as $cliente) { ?>
                <tr>
	                 <td><?php echo $cliente['idcliente']; ?></td>
	                 <td><?php echo $cliente['nombre']; ?></td>
	                 <td><?php echo $cliente['nombreempresa']; ?></td>
	                 <td><?php echo $cliente['telefono']; ?></td>
	                 <td><?php echo $cliente['correo']; ?></td>
	                 <td><?php echo $cliente['comentarios']; ?></td>
                   
	                  <td class="text-center">
	                    <p ><a type="button" class="btn btn-primary btn-table" title="Actualizar" onclick="actualizarCliente(<?php echo $cliente['idcliente'] ?>)"><i class="fa-solid fa-pen"></i></a></p>
	                  </td>
                    <td class="text-center">
                      <p ><a type="button" class="btn btn-danger btn-table" title="Eliminar" onclick="eliminarCliente(<?php echo $cliente['idcliente'] ?>, '<?php echo $cliente['nombre'] ?>')"><i class="fa-solid fa-trash"></i></a></p>
                    </td>
                    <td class="text-center">
                      <p><a type="button" class="btn btn-success btn-table" title="Detalle" onclick="consultarCliente(<?php echo $cliente['idcliente'] ?>)"><i class="fa-solid fa-magnifying-glass"></i></a></p>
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


<script src="../sistema/clientes/clientes.js"></script>