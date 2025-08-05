<?php
  include('../../clases/BD.php');
  include('../../clases/Cliente.php');

  if (isset($_POST['id'])) {
    $obj_Cliente = new Cliente();
    $cliente = $obj_Cliente->buscarCliente($_POST['id']);
  }
?>

<section id="formulario" class="mt-5 mb-5">
  <div class="container">
    <form id="form_clientes" name="form_clientes" enctype='multipart/form-data' method="POST" class="mt-4 mb-4">

      <div class="row">
        <h3 class="mb-4">Registrar Clientes</h3>
        

        <div class="col-6">
          <div class="mb-3">
            <label for="nombre" class="form-label">Nombre del cliente</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required value="<?php echo isset($cliente)?$cliente->nombre:"";?>">
          </div>
        </div>

        <div class="col-6">
          <div class="mb-3">
            <label for="nombreempresa" class="form-label">Nombre empresa</label>
            <input type="text" class="form-control" id="nombreempresa" name="nombreempresa" required value="<?php echo isset($cliente)?$cliente->nombreempresa:"";?>">
          </div>
        </div>

         <div class="col-6">
          <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>
            <input type="tel" class="form-control" id="telefono" name="telefono" required value="<?php echo isset($cliente)?$cliente->telefono:"";?>">
          </div>
        </div>

        <div class="col-6">
          <div class="mb-3">
            <label for="correo" class="form-label">Correo electrónico</label>
            <input type="email" class="form-control" id="correo" name="correo" required value="<?php echo isset($cliente)?$cliente->correo:"";?>">
          </div>
        </div>

        <div class="col-12">
          <div class="mb-3">
             <label for="comentarios" class="form-label">Comentarios</label>
             <textarea class="form-control" id="comentarios" name="comentarios" rows="3" required value="<?php echo isset($cliente)?$cliente->comentarios:"";?>"><?php echo isset($cliente)?$cliente->comentarios:"";?></textarea>
          </div>
        </div>

         <div class="col-12">
          <div class="mb-3">
            <?php if (isset($_POST['CRUD'])) { ?>
            <?php if ($_POST['CRUD'] == 1) { ?>
              <button id="btn-actualizar-clientes" type="button" class="btn btn-success btn-footer"><i class="fa-solid fa-rotate"></i> Actualizar</button> 
              <input type="hidden" name="dml" value="update"/>
              <input type="hidden" name="id" value="<?php echo $_POST['id']; ?>"/>              
              <?php } ?>
            <?php }else{ ?>
              <button type="button" class="btn btn-primary" id="btn-agregar-clientes"><i class="fa-solid fa-paper-plane"></i> Enviar</button>
              <input type="hidden" name="dml" value="insert"/>
              <?php } ?>
          </div>
        </div>

      </div>
    </form>
  </div>
</section>

<script src="../sistema/clientes/clientes.js"></script>