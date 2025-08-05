$(document).ready(function () {
  $("#btn-registro-clientes").click(function () {
    $("#container").load("../sistema/clientes/frm_clientes.php");
    $("html, body").animate({ scrollTop: 0 }, 0);
  });
});


function validarFormularioEvento() {

  if ($("#nombre").val() == "") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("nombre").focus();
    alertify.error("Debe ingresar el nombre del cliente");
    return false;
  }


   if ($("#nombreempresa").val() == "") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("nombreempresa").focus();
    alertify.error("Debe ingresar el nombre de la empresa");
    return false;
  }


  if ($("#telefono").val() == 0) {
    alertify.error("Debe seleccionar un telefoo");
    $("html, body").animate({ scrollTop: 200 }, "slow");
    document.getElementById("telefono").focus();
    return false;
  }


  if ($("#correo").val() == 0) {
    alertify.error("Debe escribir un correo");
    $("html, body").animate({ scrollTop: 200 }, "slow");
    document.getElementById("correo").focus();
    return false;
  }


  if ($("#comentarios").val() == "") {
    $("html, body").animate({ scrollTop: 0 }, "slow");
    document.getElementById("comentarios").focus();
    alertify.error("Debe ingresar comentarios");
    return false;
  }
  
  return true;
}

$("#btn-agregar-clientes").click(function () {

if (validarFormularioEvento()) {
    var parametros = new FormData($("#form_clientes")[0]);
    $.ajax({
        data: parametros,
        url: "../modulos/Control_Cliente.php",
        type: "POST",
        contentType: false,
        processData: false,
        success: function(response)
        {
          console.log(response);
          if (response == 1) {
            alertify.success("El registro del cliente se realizó correctamente.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/clientes/clientes.php"
              );
            }, 0);
          } else {
            alertify.error("Hubo un problema al registrar los datos del cliente.");
          }
        }
    });
    }
});

function actualizarCliente(id) {
  var datos = {
    id: id,
    CRUD: 1,
  };

  $.ajax({
    data: datos,
    type: "POST",
    url: "../sistema/clientes/frm_clientes.php",
    success: function (data) {
      $("html, body").animate({ scrollTop: 0 }, 0);
      $("#container").html(data);
    },
  });
}

$(document).ready(function () {
  $("#btn-actualizar-clientes").click(function () {
    
      var parametros = new FormData($("#form_clientes")[0]);
      $.ajax({
        data: parametros,
        url: "../modulos/Control_Cliente.php",
        type: "POST",
        contentType: false,
        processData: false,
        success: function (respuesta) {
          console.log(respuesta);
          if (respuesta == 1) {
            alertify.success("El registro del cliente se actualizó correctamente.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/clientes/clientes.php"
              );
            }, 0);
          } else {
            alertify.error("Hubo un problema al actualizar los datos del cliente.");
          }
        },
      });
      return false;
  });
})

function eliminarCliente(id,cliente) {
  var mensaje = "¿Esta seguro de eliminar el cliente ";
  mensaje = mensaje.concat(cliente.bold());
  mensaje = mensaje.concat("?");

  var titulo = "Eliminar Cliente";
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
        url: "../modulos/Control_Cliente.php",
        success: function (respuesta) {
          console.log(respuesta);
          if (respuesta == 1) {
            alertify.success("Se eliminó de manera correcta al cliente.");
            setTimeout(function () {
              $("html, body").animate({ scrollTop: 0 }, 0);
              $("#container").load(
                "../sistema/clientes/clientes.php"
              );
            }, 100);
          } else {
            alertify.error("Hubo un problema al eliminar al cliente.");
          }
        },
      });
    },
    function () {
      alertify.confirm().close();
    }
  );
}

function consultarCliente(id) {
  var datos = {
    id: id,
    CRUD: 0,
   };

  $.ajax({
    data: datos,
    type: "POST",
    url: "../sistema/clientes/frm_clientes.php",
    success: function (data) {
      $("html, body").animate({ scrollTop: 0 }, 0);
      $("#container").html(data);
    },
});
}