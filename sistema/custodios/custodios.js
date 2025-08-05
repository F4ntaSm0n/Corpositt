$(document).ready(function () {
  $("#btn-registro-custodio").click(function () {
    $("#container").load("../sistema/custodios/frm_custodios.php");
    $("html, body").animate({ scrollTop: 0 }, 0);
  });
});


// Validar el formulario
function validarFormularioEvento() {

 if ($("#nombre").val() == "") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("nombre").focus();
    alertify.error("Debe ingresar el nombre del custodio");
    return false;
  }

  if ($("#apellidopaterno").val() == "") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("apellidopaterno").focus();
    alertify.error("Debe ingresar el apellido del custodio");
    return false;
  }

  if ($("#curp").val() == "") {
    $("html, body").animate({ scrollTop: 200 }, "slow");
    document.getElementById("curp").focus();
    alertify.error("Debe ingresar el curp del custodio");
    return false;
  }

  if ($("#rfc").val() == "") {
    $("html, body").animate({ scrollTop: 200 }, "slow");
    document.getElementById("rfc").focus();
    alertify.error("Debe escribir el rfc del custodio");
    return false;
  }

  if ($("#telefono").val() == "") {
    $("html, body").animate({ scrollTop: 200 }, "slow");
    document.getElementById("telefono").focus();
    alertify.error("Debe escribir el teléfono del custodio");
    return false;
  }

  if ($("#aniosexperiencia").val() == "") {
    $("html, body").animate({ scrollTop: 200 }, "slow");
    document.getElementById("aniosexperiencia").focus();
    alertify.error("Debe escribir los años de experiencia del custodio");
    return false;
  }

  if ($("#calle").val() == "") {
    $("html, body").animate({ scrollTop: 400 }, "slow");
    document.getElementById("calle").focus();
    alertify.error("Debe ingresar la calle del domicilio");
    return false;
  }

  if ($("#numeroexterior").val() == "") {
    $("html, body").animate({ scrollTop: 400 }, "slow");
    document.getElementById("numeroexterior").focus();
    alertify.error("Debe ingresar el número exterior");
    return false;
  }

  if ($("#numerointerior").val() == "") {
    $("html, body").animate({ scrollTop: 400 }, "slow");
    document.getElementById("numerointerior").focus();
    alertify.error("Debe ingresar el número interior");
    return false;
  }

  if ($("#colonia").val() == "") {
    $("html, body").animate({ scrollTop: 400 }, "slow");
    document.getElementById("colonia").focus();
    alertify.error("Debe ingresar la colonia");
    return false;
  }

  if ($("#codigopostal").val() == "") {
    $("html, body").animate({ scrollTop: 400 }, "slow");
    document.getElementById("codigopostal").focus();
    alertify.error("Debe ingresar el código postal");
    return false;
  }

  if ($("#estado").val() == 0) {
    $("html, body").animate({ scrollTop: 400 }, "slow");
    document.getElementById("estado").focus();
    alertify.error("Debe seleccionar un estado");
    return false;
  }
  
  return true;
}


// Registrar articlo
$("#btn-agregar-custodio").click(function () {

if (validarFormularioEvento()) {
    var parametros = new FormData($("#form_custodio")[0]);
    $.ajax({
        data: parametros,
        url: "../modulos/Control_Custodio.php",
        type: "POST",
        contentType: false,
        processData: false,
        success: function(response)
        {
          console.log(response);
          if (response == 1) {
            alertify.success("El registro del custodio se realizó correctamente.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/custodios/custodios.php"
              );
            }, 0);
          } else {
            alertify.error("Hubo un problema al registrar los datos del custodio.");
          }
        }
    });
    }
});

// Actualizar evento
function actualizarCustodio(id) {
  var datos = {
    id: id,
    CRUD: 1,
  };

  $.ajax({
    data: datos,
    type: "POST",
    url: "../sistema/custodios/frm_custodios.php",
    success: function (data) {
      $("html, body").animate({ scrollTop: 0 }, 0);
      $("#container").html(data);
    },
  });
}

$(document).ready(function () {
  $("#btn-actualizar-custodio").click(function () {
    
      var parametros = new FormData($("#form_custodio")[0]);
      $.ajax({
        data: parametros,
        url: "../modulos/Control_Custodio.php",
        type: "POST",
        contentType: false,
        processData: false,
        success: function (respuesta) {
          console.log(respuesta);
          if (respuesta == 1) {
            alertify.success("El registro del custodio se actualizó correctamente.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/custodios/custodios.php"
              );
            }, 0);
          } else {
            alertify.error("Hubo un problema al actualizar los datos del custodio.");
          }
        },
      });
      return false;
  });
})



// Eliminar evento
function eliminarCustodio(id,custodio) {
  var mensaje = "¿Esta seguro de eliminar al custodio ";
  mensaje = mensaje.concat(custodio.bold());
  mensaje = mensaje.concat("?");

  var titulo = "Eliminar Custodio";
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
        url: "../modulos/Control_Custodio.php",
        success: function (respuesta) {
          console.log(respuesta);
          if (respuesta == 1) {
            alertify.success("Se eliminó de manera correcta al custodio.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/custodios/custodios.php"
              );
            }, 100);
          } else {
            alertify.error("Hubo un problema al eliminar al custodio.");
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
function consultarCustodio(id) {
  var datos = {
    id: id,
    CRUD: 0,
   };

  $.ajax({
    data: datos,
    type: "POST",
    url: "../sistema/custodios/frm_custodios.php",
    success: function (data) {
      $("html, body").animate({ scrollTop: 0 }, 0);
      $("#container").html(data);
},
});
}