$(document).ready(function () {
  $("#btn-registro-rutas").click(function () {
    $("#container").load("../sistema/rutas/frm_rutas.php");
    $("html, body").animate({ scrollTop: 0 }, 0);
  });
});


// Validar el formulario
function validarFormularioEvento() {

  if ($("#pagocasetas").val() == "") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("pagocasetas").focus();
    alertify.error("Debe indicar si hay pago de casetas");
    return false;
  }


   if ($("#costocaseta").val() == "") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("costocaseta").focus();
    alertify.error("Debe ingresar el costo de las casetas");
    return false;
  }



  if ($("#tiempoaproximado").val() =="") {
    alertify.error("Debe ingresar un tiempo aproximado");
    $("html, body").animate({ scrollTop: 200 }, "slow");
    document.getElementById("tiempoaproximado").focus();
    return false;
  }


  if ($("#descripcion").val() == "") {
    alertify.error("Debe escribir la descripción");
    $("html, body").animate({ scrollTop: 200 }, "slow");
    document.getElementById("descripcion").focus();
    return false;
  }

  if ($("#idestadoinicio").val() == "0") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("idestadoinicio").focus();
    alertify.error("Debe seleccionar un estado de inicio");
    return false;
  }

  if ($("#idestadofin").val() == "0") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("idestadofin").focus();
    alertify.error("Debe seleccionar un estado final");
    return false;
  }  

  
  return true;
}


// Registrar articlo
$("#btn-agregar-ruta").click(function () {

if (validarFormularioEvento()) {
    var parametros = new FormData($("#form_rutas")[0]);
    $.ajax({
        data: parametros,
        url: "../modulos/Control_Ruta.php",
        type: "POST",
        contentType: false,
        processData: false,
        success: function(response)
        {
          console.log(response);
          if (response == 1) {
            alertify.success("El registro de la ruta se realizó correctamente.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/rutas/rutas.php"
              );
            }, 0);
          } else {
            alertify.error("Hubo un problema al registrar los datos de la ruta.");
          }
        }
    });
    }
});

// Actualizar evento
function actualizarRuta(id) {
  var datos = {
    id: id,
    CRUD: 1,
  };

  $.ajax({
    data: datos,
    type: "POST",
    url: "../sistema/rutas/frm_rutas.php",
    success: function (data) {
      $("html, body").animate({ scrollTop: 0 }, 0);
      $("#container").html(data);
    },
  });
}

$(document).ready(function () {
  $("#btn-actualizar-ruta").click(function () {
    
      var parametros = new FormData($("#form_rutas")[0]);
      $.ajax({
        data: parametros,
        url: "../modulos/Control_Ruta.php",
        type: "POST",
        contentType: false,
        processData: false,
        success: function (respuesta) {
          console.log(respuesta);
          if (respuesta == 1) {
            alertify.success("El registro de la ruta se actualizó correctamente.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/rutas/rutas.php"
              );
            }, 0);
          } else {
            alertify.error("Hubo un problema al actualizar los datos de la ruta.");
          }
        },
      });
      return false;
  });
})



// Eliminar evento
function eliminarRuta(id,ruta) {
  var mensaje = "¿Esta seguro de eliminar la ruta ";
  mensaje = mensaje.concat(ruta.bold());
  mensaje = mensaje.concat("?");

  var titulo = "Eliminar Ruta";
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
        url: "../modulos/Control_Ruta.php",
        success: function (respuesta) {
          console.log(respuesta);
          if (respuesta == 1) {
            alertify.success("Se eliminó de manera correcta la ruta.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/rutas/rutas.php"
              );
            }, 100);
          } else {
            alertify.error("Hubo un problema al eliminar la ruta.");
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
function consultarRuta(id) {
  var datos = {
    id: id,
    CRUD: 0,
   };

  $.ajax({
    data: datos,
    type: "POST",
    url: "../sistema/rutas/frm_rutas.php",
    success: function (data) {
      $("html, body").animate({ scrollTop: 0 }, 0);
      $("#container").html(data);
    },
  });
}