<?php
  include('../../clases/BD.php');
  include('../../clases/Custodia.php');
  include('../../clases/Custodio.php');
  include('../../clases/Cliente.php');
  include('../../clases/Ruta.php');
  include('../../clases/Auto.php');




  //Se incluye la BD para la conexión

  $obj_Custodio = new Custodio();
  $arr_custodio = $obj_Custodio->buscarTodos();

  $obj_Cliente = new Cliente();
  $arr_cliente = $obj_Cliente->buscarTodos();

  $obj_Ruta = new Ruta();
  $arr_ruta = $obj_Ruta->buscarTodos();

  $obj_Automovil = new Auto();
  $arr_automovil = $obj_Automovil->buscarTodos();

  //Se pregunta si el ID del articulo 
  if (isset($_POST['id'])) {
    $obj_Custodia = new Custodia();
    $custodia = $obj_Custodia->buscarCustodia($_POST['id']);
  }
?>

<section id="formulario" class="mt-5 mb-5">
  <div class="container">
    <form id="form_custodia" name="form_custodia" enctype='multipart/form-data' method="POST" class="mt-4 mb-4">

      <div class="row">
        <h3 class="mb-4">Registrar Custodias</h3>
        

        <div class="col-6">
          <div class="mb-3">
            <label for="nombre" class="form-label">Nombre de la custodia</label>
            <input type="text" class="form-control" id="mombre" name="nombre" required value="<?php echo isset($custodia)?$custodia->nombre:"";?>">
          </div>
        </div>

        <div class="col-6">
          <div class="mb-3">
            <label for="fecha" class="form-label">Fecha</label>
            <input type="date" class="form-control" id="fecha" name="fecha" required value="<?php echo isset($custodia)?$custodia->fecha:"";?>">
          </div>
        </div>


        <div class="col-12">
          <div class="mb-3">
             <label for="comentario" class="form-label">Comentarios</label>
             <textarea class="form-control" id="comentario" name="comentario" rows="3" ><?php echo isset($custodia)?$custodia->comentario:"";?></textarea>
          </div>
        </div>

        <div class="col-6">
            <div class="mb-3">
                <label for="idcustodio" class="form-label">Custodio</label>
                <select class="form-select" id="idcustodio" name="idcustodio" required>
                <option value="0">Selecciona el custodio</option>
                <?php foreach ($arr_custodio as $custodio) { ?>
                    <option value="<?php echo $custodio['idcustodio']; ?>"
                    <?php if (isset($custodia) && $custodia->idcustodio == $custodio['idcustodio']) { echo 'selected'; } ?>>
                    <?php echo $custodio['nombre']; ?>
                    </option>
                <?php } ?>
                </select>
            </div>
        </div>

        <div class="col-6">
            <div class="mb-3">
                <label for="idruta" class="form-label">Rutas</label>
                <select class="form-select" id="idruta" name="idruta" required>
                <option value="0">Selecciona la ruta</option>
                <?php foreach ($arr_ruta as $ruta) { ?>
                    <option value="<?php echo $ruta['idruta']; ?>"
                    <?php if (isset($custodia) && $custodia->idruta == $ruta['idruta']) { echo 'selected'; } ?>>
                    <?php echo $ruta['descripcion']; ?>
                    </option>
                <?php } ?>
                </select>
            </div>
        </div>

        <div class="col-6">
            <div class="mb-3">
                <label for="idcliente" class="form-label">Clientes</label>
                <select class="form-select" id="idcliente" name="idcliente" required>
                <option value="0">Selecciona un cliente</option>
                <?php foreach ($arr_cliente as $cliente) { ?>
                    <option value="<?php echo $cliente['idcliente']; ?>"
                    <?php if (isset($custodia) && $custodia->idcliente == $cliente['idcliente']) { echo 'selected'; } ?>>
                    <?php echo $cliente['nombre']; ?>
                    </option>
                <?php } ?>
                </select>
            </div>
        </div>


        <div class="col-12">
          <div class="mb-3">
            <?php if (isset($_POST['CRUD'])) { ?>
            <?php if ($_POST['CRUD'] == 1) { ?>
              <button id="btn-actualizar-custodia" type="button" class="btn btn-success btn-footer"><i class="fa-solid fa-rotate"></i> Actualizar</button> 
              <input type="hidden" name="dml" value="update"/>
              <input type="hidden" name="id" value="<?php echo $_POST['id']; ?>"/>              
              <?php } ?>
            <?php }else{ ?>
              <button type="button" class="btn btn-primary" id="btn-agregar-custodia"><i class="fa-solid fa-paper-plane"></i> Enviar</button>
              <input type="hidden" name="dml" value="insert"/>
              <?php } ?>
          </div>
        </div>

      </div>
    </form>
  </div>
</section>

<script src="../sistema/custodias/custodias.js"></script>   