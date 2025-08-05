$(document).ready(function () {
  $("#btn-registro-automoviles").click(function () {
    $("#container").load("../sistema/automoviles/frm_automoviles.php");
    $("html, body").animate({ scrollTop: 0 }, 0);
  });
});


// Validar el formulario
function validarFormularioEvento() {

  if ($("#marca").val() == "") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("nombre").focus();
    alertify.error("Debe ingresar la marca del automovil");
    return false;
  }


   if ($("#tipo").val() == "") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("tipo").focus();
    alertify.error("Debe ingresar el tipo de automovil");
    return false;
  }



  if ($("#color").val() =="") {
    alertify.error("Debe ingresar un color de automovil");
    $("html, body").animate({ scrollTop: 200 }, "slow");
    document.getElementById("color").focus();
    return false;
  }


  if ($("#anio").val() == "") {
    alertify.error("Debe escribir el añó del automovil");
    $("html, body").animate({ scrollTop: 200 }, "slow");
    document.getElementById("anio").focus();
    return false;
  }


  if ($("#placas").val() == "") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("placas").focus();
    alertify.error("Debe ingresar las placas del automovil");
    return false;
  }

   if ($("#descripcionpercance").val() == "") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("descripcionpercance").focus();
    alertify.error("Debe ingresar una descripción");
    return false;
  }

  if ($("#idcustodio").val() == "0") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("idcustodio").focus();
    alertify.error("Debe seleccionar un dueño");
    return false;
  }


  
  return true;
}


// Registrar articlo
$("#btn-agregar-automoviles").click(function () {

if (validarFormularioEvento()) {
    var parametros = new FormData($("#form_automovil")[0]);
    $.ajax({
        data: parametros,
        url: "../modulos/Control_Auto.php",
        type: "POST",
        contentType: false,
        processData: false,
        success: function(response)
        {
          console.log(response);
          if (response == 1) {
            alertify.success("El registro del automovil se realizó correctamente.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/automoviles/automoviles.php"
              );
            }, 0);
          } else {
            alertify.error("Hubo un problema al registrar los datos del automovil.");
          }
        }
    });
    }
});

// Actualizar evento
function actualizarAutomovil(id) {
  var datos = {
    id: id,
    CRUD: 1,
  };

  $.ajax({
    data: datos,
    type: "POST",
    url: "../sistema/automoviles/frm_automoviles.php",
    success: function (data) {
      $("html, body").animate({ scrollTop: 0 }, 0);
      $("#container").html(data);
    },
  });
}

$(document).ready(function () {
  $("#btn-actualizar-automoviles").click(function () {
    
      var parametros = new FormData($("#form_automovil")[0]);
      $.ajax({
        data: parametros,
        url: "../modulos/Control_Auto.php",
        type: "POST",
        contentType: false,
        processData: false,
        success: function (respuesta) {
          console.log(respuesta);
          if (respuesta == 1) {
            alertify.success("El registro del automovil se actualizó correctamente.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/automoviles/automoviles.php"
              );
            }, 0);
          } else {
            alertify.error("Hubo un problema al actualizar los datos del automovil.");
          }
        },
      });
      return false;
  });
})



// Eliminar evento
function eliminarAutomovil(id,automovil) {
  var mensaje = "¿Esta seguro de eliminar el automovil ";
  mensaje = mensaje.concat(automovil.bold());
  mensaje = mensaje.concat("?");

  var titulo = "Eliminar Automovil";
  alertify.confirm(
    titulo,
    mensaje,
    function () {
      var dml = "delete";
      var datos = {
        id: id,
        dml: dml,
      };
      $.ajax({
        data: datos,
        type: "POST",
        url: "../modulos/Control_Auto.php",
        success: function (respuesta) {
          console.log(respuesta);
          if (respuesta == 1) {
            alertify.success("Se eliminó de manera correcta al automovil.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/automoviles/automoviles.php"
              );
            }, 100);
          } else {
            alertify.error("Hubo un problema al eliminar al automovil.");
          }
        },
      });
    },
    function () {
      alertify.confirm().close();
    }
  );
}


// Consultar evento
function consultarAutomovil(id) {
  var datos = {
    id: id,
    CRUD: 0,
   };

  $.ajax({
    data: datos,
    type: "POST",
    url: "../sistema/automoviles/frm_automoviles.php",
    success: function (data) {
      $("html, body").animate({ scrollTop: 0 }, 0);
      $("#container").html(data);
},
});
}