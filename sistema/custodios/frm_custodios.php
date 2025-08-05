<?php
  include('../../clases/BD.php');
  include('../../clases/Custodio.php');
  include('../../clases/Estado.php');
  //Se incluye la BD para la conexión

  //Se definen los objetos. Son catalogos asi que se usa buscarTodos()
  $obj_Estado = new Estado();
  $arr_estado = $obj_Estado->buscarTodos();


  //Se pregunta si el ID del articulo 
  if (isset($_POST['id'])) {
    $obj_Custodio = new Custodio();
    $custodio = $obj_Custodio->buscarCustodio($_POST['id']);
  }

?>

<section id="formulario" class="mt-5 mb-5">
  <div class="container">
    <form id="form_custodio" name="form_custodio" enctype='multipart/form-data' method="POST" class="mt-4 mb-4">

      <div class="row">
        <h3 class="mb-4">Registrar Custodios</h3>
        

        <div class="col-6">
          <div class="mb-3">
            <label for="nombre" class="form-label">Nombre</label>
            <input type="text" class="form-control" id="nombre" name="nombre" required value="<?php echo isset($custodio)?$custodio->nombre:"";?>">
          </div>
        </div>

        <div class="col-6">
          <div class="mb-3">
            <label for="paterno" class="form-label">Apellido paterno</label>
            <input type="text" class="form-control" id="paterno" name="paterno" required value="<?php echo isset($custodio)?$custodio->apellidopaterno:"";?>">
          </div>
        </div>

        <div class="col-6">
          <div class="mb-3">
            <label for="materno" class="form-label">Apellido materno</label>
            <input type="text" class="form-control" id="materno" name="materno" value="<?php echo isset($custodio)?$custodio->apellidomaterno:"";?>">
          </div>
        </div>

        <div class="col-6">
          <div class="mb-3">
            <label for="curp" class="form-label">CURP</label>
            <input type="text" class="form-control" id="curp" name="curp" required minlength="18" maxlength="18" pattern=".{18}" value="<?php echo isset($custodio)?$custodio->curp:"";?>">
          </div>
        </div>

        <div class="col-6">
          <div class="mb-3">
            <label for="curp" class="form-label">RFC</label>
            <input type="text" class="form-control" id="rfc" name="rfc" required minlength="13" maxlength="13" pattern=".{13}" value="<?php echo isset($custodio)?$custodio->rfc:"";?>">
          </div>    
        </div>

        <div class="col-6">
          <div class="mb-3">
            <label for="telefono" class="form-label">Teléfono</label>
            <input type="tel" class="form-control" id="telefono" name="telefono" required value="<?php echo isset($custodio)?$custodio->telefono:"";?>">
          </div>
        </div>

        <div class="col-6">
          <div class="mb-3">
            <label for="calle" class="form-label">Calle</label>
            <input type="text" class="form-control" id="calle" name="calle" required value="<?php echo isset($custodio)?$custodio->calle:"";?>">
          </div>
        </div>

        <div class="col-3">
          <div class="mb-3">
            <label for="exterior" class="form-label">Número exterior</label>
            <input type="text" class="form-control" id="exterior" name="exterior" required value="<?php echo isset($custodio)?$custodio->numeroexterior:"";?>">
          </div>
        </div>

        <div class="col-3">
          <div class="mb-3">
            <label for="interior" class="form-label">Número interior</label>
            <input type="text" class="form-control" id="interior" name="interior" required value="<?php echo isset($custodio)?$custodio->numerointerior:"";?>">
          </div>
        </div>

        <div class="col-3">
          <div class="mb-3">
            <label for="codigoPostal" class="form-label">Código Postal</label>
            <input type="text" class="form-control" id="codigoPostal" name="codigoPostal" required value="<?php echo isset($custodio)?$custodio->codigopostal:"";?>">
          </div>
        </div>

        <div class="col-6">
          <div class="mb-3">
            <label for="colonia" class="form-label">Colonia</label>
            <input type="text" class="form-control" id="colonia" name="colonia" required value="<?php echo isset($custodio)?$custodio->colonia:"";?>">
          </div>
        </div>

    <div class="col-6">
      <div class="mb-3">
        <label for="estado" class="form-label">Estado</label>
        <select class="form-select" id="estado" name="estado" required>
          <option value="0">Selecciona un estado</option>
          <?php foreach ($arr_estado as $estado) { ?>
            <option value="<?php echo $estado['idestadorepublica']; ?>"
              <?php if (isset($custodio) && $custodio->idestadorepublica == $estado['idestadorepublica']) { echo 'selected'; } ?>>
              <?php echo $estado['nombre']; ?>
            </option>
          <?php } ?>
        </select>
      </div>
    </div>


         <div class="col-6">
          <div class="mb-3">
            <label for="anio" class="form-label">Años de experiencia</label>
            <input type="number" class="form-control" id="aniosexperiencia" name="aniosexperiencia" required value="<?php echo isset($custodio)?$custodio->aniosexperiencia:"";?>">
          </div>
        </div>


        <div class="col-12">
          <div class="mb-3">
            <?php if (isset($_POST['CRUD'])) { ?>
            <?php if ($_POST['CRUD'] == 1) { ?>
              <button id="btn-actualizar-custodio" type="button" class="btn btn-success btn-footer"><i class="fa-solid fa-rotate"></i> Actualizar</button> 
              <input type="hidden" name="dml" value="update"/>
              <input type="hidden" name="id" value="<?php echo $_POST['id']; ?>"/>    
              <input type="hidden" name="iddomicilio" value="<?= $custodio->iddomicilio ?>">          
              <?php } ?>
            <?php }else{ ?>
              <button type="button" class="btn btn-primary" id="btn-agregar-custodio"><i class="fa-solid fa-paper-plane"></i> Enviar</button>
              <input type="hidden" name="dml" value="insert"/>
              <?php } ?>
          </div>
        </div>


      </div>
    </form>
  </div>
</section>


<script src="../sistema/custodios/custodios.js"></script>