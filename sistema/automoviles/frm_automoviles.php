<?php
  include('../../clases/BD.php');
  include('../../clases/Auto.php');
  include('../../clases/Custodio.php');

  //Se incluye la BD para la conexión

  $obj_Custodio = new Custodio();
  $arr_custodio = $obj_Custodio->buscarTodos();

  //Se pregunta si el ID del articulo 
  if (isset($_POST['id'])) {
    $obj_Automovil = new Auto();
    $automovil = $obj_Automovil->buscarAutomovil($_POST['id']);
  }
?>



<section id="formulario" class="mt-5 mb-5">
  <div class="container">
    <form id="form_automovil" name="form_automovil" enctype='multipart/form-data' method="POST" class="mt-4 mb-4">

      <div class="row">
        <h3 class="mb-4">Registrar Automoviles</h3>
        
        <div class="col-6">
          <div class="mb-3">
            <label for="marca" class="form-label">Marca</label>
            <input type="text" class="form-control" id="marca" name="marca" required value="<?php echo isset($automovil)?$automovil->marca:"";?>">
          </div>
        </div>

        <div class="col-6">
          <div class="mb-3">
            <label for="tipo" class="form-label">Sedan o Coupé</label>
            <input type="text" class="form-control" id="tipo" name="tipo" required value="<?php echo isset($automovil)?$automovil->tipo:"";?>">
          </div>
        </div>

        <div class="col-6">
          <div class="mb-3">
            <label for="color" class="form-label">Color</label>
            <input type="text" class="form-control" id="color" name="color" required value="<?php echo isset($automovil)?$automovil->color:"";?>">
          </div>
        </div>

        <div class="col-3">
          <div class="mb-3">
            <label for="anio" class="form-label">Año</label>
            <input type="text" class="form-control" id="anio" name="anio" maxlength="4" pattern="\d{4}" required value="<?php echo isset($automovil)?$automovil->anio:"";?>">
          </div>
        </div>

        <div class="col-3">
          <div class="mb-3">
            <label for="placas" class="form-label">Placas</label>
            <input type="text" class="form-control" id="placas" name="placas"  minlength="8" maxlength="8" pattern=".{12}" required value="<?php echo isset($automovil)?$automovil->placas:"";?>">
          </div>
        </div>

        <div class="col-12">
          <div class="mb-3">
             <label for="descripcionpercance" class="form-label">Descripción de percances</label>
             <textarea class="form-control" id="descripcionpercance" name="descripcionpercance" rows="3"><?php echo isset($automovil)?$automovil->descripcionpercance:"";?></textarea>
          </div>
        </div>

        <div class="col-12">
          <p>Disponibilidad: </p>
            <div class="mb-3">
               <div class="form-check">
                <input class="form-check-input" type="radio" name="disponibilidad" id="disponibilidad" <?php if(isset($automovil)) { if ($automovil->disponibilidad == "SI") { ?> checked <?php }}?> value="SI">
                <label class="form-check-label" for="disponibilidad">
                  Sí
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="disponibilidad" id="oDisponibilidad" value="NO" <?php if(isset($automovil)) { if ($automovil->disponibilidad == "NO") { ?> checked <?php }}?>>
                <label class="form-check-label" for="disponibilidad">
                  No
                </label>
              </div>
            </div>
        </div>

        <div class="col-6">
      <div class="mb-3">
        <label for="idcustodio" class="form-label">Dueño</label>
        <select class="form-select" id="idcustodio" name="idcustodio" required>
          <option value="0">Selecciona el dueño</option>
          <?php foreach ($arr_custodio as $custodio) { ?>
            <option value="<?php echo $custodio['idcustodio']; ?>"
              <?php if (isset($automovil) && $automovil->idcustodio == $custodio['idcustodio']) { echo 'selected'; } ?>>
              <?php echo $custodio['nombre']; ?>
            </option>
          <?php } ?>
        </select>
      </div>
    </div>


        <div class="col-12">
          <div class="mb-3">
            <?php if (isset($_POST['CRUD'])) { ?>
            <?php if ($_POST['CRUD'] == 1) { ?>
              <button id="btn-actualizar-automoviles" type="button" class="btn btn-success btn-footer"><i class="fa-solid fa-rotate"></i> Actualizar</button> 
              <input type="hidden" name="dml" value="update"/>
              <input type="hidden" name="id" value="<?php echo $_POST['id']; ?>"/>              
              <?php } ?>
            <?php }else{ ?>
              <button type="button" class="btn btn-primary" id="btn-agregar-automoviles"><i class="fa-solid fa-paper-plane"></i> Enviar</button>
              <input type="hidden" name="dml" value="insert"/>
              <?php } ?>
          </div>
        </div>

      </div>
    </form>
  </div>
</section>
<script src="../sistema/automoviles/automoviles.js"></script>