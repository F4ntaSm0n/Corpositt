<?php
  include('../../clases/BD.php');
  include('../../clases/Ruta.php');
  include('../../clases/Estado.php');

  //Se incluye la BD para la conexión

  $obj_Estado = new Estado();
  $arr_estado = $obj_Estado->buscarTodos();

  //Se pregunta si el ID del articulo 
  if (isset($_POST['id'])) {
    $obj_Ruta = new Ruta();
    $ruta = $obj_Ruta->buscarRuta($_POST['id']);
  }
?>



<section id="formulario" class="mt-5 mb-5">
  <div class="container">
    <form id="form_rutas" name="form_rutas" enctype='multipart/form-data' method="POST" class="mt-4 mb-4">

      <div class="row">
        <h3 class="mb-4">Registrar Rutas</h3>
        

        <div class="col-6">
            <div class="mb-3">
                <label for="idestadoinicio" class="form-label">Estado inicial</label>
                <select class="form-select" id="estadoinicio" name="idestadoinicio" required>
                <option value="0">Selecciona un estado</option>
                <?php foreach ($arr_estado as $estado) { ?>
                    <option value="<?php echo $estado['idestadorepublica']; ?>"
                        <?php if (isset($ruta) && $ruta->idestadoinicio == $estado['idestadorepublica']) { echo 'selected'; } ?>>
                        <?php echo $estado['nombre']; ?>
                    </option>
                <?php } ?>
                </select>
            </div>
        </div>

        <div class="col-6">
            <div class="mb-3">
                <label for="idestadofin" class="form-label">Estado final</label>
                <select class="form-select" id="idestadofin" name="idestadofin" required>
                <option value="0">Selecciona un estado</option>
                <?php foreach ($arr_estado as $estado) { ?>
                    <option value="<?php echo $estado['idestadorepublica']; ?>"
                        <?php if (isset($ruta) && $ruta->idestadofin == $estado['idestadorepublica']) { echo 'selected'; } ?>>
                        <?php echo $estado['nombre']; ?>
                    </option>
                <?php } ?>
                </select>
            </div>
        </div>

        <div class="col-12">
          <p>Pago de casetas: </p>
            <div class="mb-3">
               <div class="form-check">
                <input class="form-check-input" type="radio" name="pagocasetas" id="pagocasetas" <?php if(isset($ruta)) { if ($ruta->pagocasetas == "SI") { ?> checked <?php }}?> value="SI">
                <label class="form-check-label" for="pagocasetas">
                  Sí
                </label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="pagocasetas" id="noPagoCasetas" value="NO" <?php if(isset($ruta)) { if ($ruta->pagocasetas == "NO") { ?> checked <?php }}?>>
                <label class="form-check-label" for="pagocasetas">
                  No
                </label>
              </div>
            </div>
        </div>

        <div class="col-6">
          <div class="mb-3">
            <label for="costocaseta" class="form-label">Costo de casetas: </label>
            <input type="number" class="form-control" id="costocaseta" name="costocaseta" required value="<?php echo isset($ruta)?$ruta->costocaseta:"";?>">
          </div>
        </div>

        <div class="col-6">
          <div class="mb-3">
            <label for="tiempoaproximado" class="form-label">Tiempo aproximado</label>
            <input type="text" class="form-control" id="tiempoaproximado" name="tiempoaproximado" required minlength="5" maxlength="5" pattern="d{5}" value="<?php echo isset($ruta)?$ruta->tiempoaproximado:"";?>">
          </div>
        </div>

        <div class="col-12">
          <div class="mb-3">
             <label for="descripcion" class="form-label">Descripción de demoras</label>
             <textarea class="form-control" id="descripcion" name="descripcion" rows="3" ><?php echo isset($ruta)?$ruta->descripcion:"";?></textarea>
          </div>
        </div>


        <div class="col-12">
          <div class="mb-3">
            <?php if (isset($_POST['CRUD'])) { ?>
            <?php if ($_POST['CRUD'] == 1) { ?>
              <button id="btn-actualizar-ruta" type="button" class="btn btn-success btn-footer"><i class="fa-solid fa-rotate"></i> Actualizar</button> 
              <input type="hidden" name="dml" value="update"/>
              <input type="hidden" name="id" value="<?php echo $_POST['id']; ?>"/>              
              <?php } ?>
            <?php }else{ ?>
              <button type="button" class="btn btn-primary" id="btn-agregar-ruta"><i class="fa-solid fa-paper-plane"></i> Enviar</button>
              <input type="hidden" name="dml" value="insert"/>
              <?php } ?>
          </div>
        </div>

      </div>
    </form>
  </div>
</section>
<script src="../sistema/rutas/rutas.js"></script>