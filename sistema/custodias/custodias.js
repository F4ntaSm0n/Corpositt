$(document).ready(function () {
  $("#btn-registro-custodias").click(function () {
    $("#container").load("../sistema/custodias/frm_custodias.php");
    $("html, body").animate({ scrollTop: 0 }, 0);
  });
});


// Validar el formulario
function validarFormularioEvento() {

  if ($("#nombre").val() == "") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("nombre").focus();
    alertify.error("Debe ingresar el nombre de la custodia");
    return false;
  }


   if ($("#fecha").val() == "") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("tipo").focus();
    alertify.error("Debe ingresar la fecha de registro de la custodia");
    return false;
  }



  if ($("#comentario").val() =="") {
    alertify.error("Debe ingresar un comentario para la custodia");
    $("html, body").animate({ scrollTop: 200 }, "slow");
    document.getElementById("comentario").focus();
    return false;
  }


  if ($("#idcustodio").val() == "0") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("idcustodio").focus();
    alertify.error("Debe seleccionar un dueño");
    return false;
  }

    if ($("#idruta").val() == "0") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("idruta").focus();
    alertify.error("Debe seleccionar una ruta");
    return false;
  }

    if ($("#idcliente").val() == "0") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("idcliente").focus();
    alertify.error("Debe seleccionar un cliente");
    return false;
  }
  
  return true;
}


// Registrar articlo
$("#btn-agregar-custodia").click(function () {

if (validarFormularioEvento()) {
    var parametros = new FormData($("#form_custodia")[0]);
    $.ajax({
        data: parametros,
        url: "../modulos/Control_Custodia.php",
        type: "POST",
        contentType: false,
        processData: false,
        success: function(response)
        {
          console.log(response);
          if (response == 1) {
            alertify.success("El registro de la custodia se realizó correctamente.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/custodias/custodias.php"
              );
            }, 0);
          } else {
            alertify.error("Hubo un problema al registrar los datos de la custodia.");
          }
        }
    });
    }
});

// Actualizar evento
function actualizarCustodia(id) {
  var datos = {
    id: id,
    CRUD: 1,
  };

  $.ajax({
    data: datos,
    type: "POST",
    url: "../sistema/custodias/frm_custodias.php",
    success: function (data) {
      $("html, body").animate({ scrollTop: 0 }, 0);
      $("#container").html(data);
    },
  });
}

$(document).ready(function () {
  $("#btn-actualizar-custodia").click(function () {
    
      var parametros = new FormData($("#form_custodia")[0]);
      $.ajax({
        data: parametros,
        url: "../modulos/Control_Custodia.php",
        type: "POST",
        contentType: false,
        processData: false,
        success: function (respuesta) {
          console.log(respuesta);
          if (respuesta == 1) {
            alertify.success("El registro de la custodia se actualizó correctamente.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/custodias/custodias.php"
              );
            }, 0);
          } else {
            alertify.error("Hubo un problema al actualizar los datos de la custodia.");
          }
        },
      });
      return false;
  });
})



// Eliminar evento
function eliminarCustodia(id,custodia) {
  var mensaje = "¿Esta seguro de eliminar la custodia ";
  mensaje = mensaje.concat(custodia.bold());
  mensaje = mensaje.concat("?");

  var titulo = "Eliminar Custodia";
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
        url: "../modulos/Control_Custodia.php",
        success: function (respuesta) {
          console.log(respuesta);
          if (respuesta == 1) {
            alertify.success("Se eliminó de manera correcta la custodia.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/custodias/custodias.php"
              );
            }, 100);
          } else {
            alertify.error("Hubo un problema al eliminar la custodia.");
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
function consultarCustodia(id) {
  var datos = {
    id: id,
    CRUD: 0,
   };

  $.ajax({
    data: datos,
    type: "POST",
    url: "../sistema/custodias/frm_custodias.php",
    success: function (data) {
      $("html, body").animate({ scrollTop: 0 }, 0);
      $("#container").html(data);
    },
  });
}