// Rutas
$(document).ready(function () {
  $("#btn_inicio").click(function () {
    $("#container").load("../sistema/inicio/frm_inicio_reportes.php");
  });

  $("#btn_articulos").click(function () {
    $("#container").load("../sistema/articulos/articulos.php");
  });

  $("#btn_clientes").click(function () {
    $("#container").load("../sistema/clientes/clientes.php");
  });

 $("#btn_custodios").click(function () {
    $("#container").load("../sistema/custodios/custodios.php");
});

  $("#btn_automoviles").click(function () {
    $("#container").load("../sistema/automoviles/automoviles.php");
  });

  $("#btn_rutas").click(function () {
    $("#container").load("../sistema/rutas/rutas.php");
  });

  $("#btn_custodias").click(function () {
    $("#container").load("../sistema/custodias/custodias.php");
  });
  
});
