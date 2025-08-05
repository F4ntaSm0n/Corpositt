<?php
  include('../clases/BD.php');
  include('../clases/Cliente.php');

  setlocale(LC_ALL, "es_ES");
  date_default_timezone_set("America/Mexico_City");
  $obj_Cliente = new Cliente();

  if ($_POST['dml'] == 'insert') {
    $nombre = $_POST['nombre'];
    $nombreempresa = $_POST['nombreempresa'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $comentarios = $_POST['comentarios'];

    $obj_Cliente->agregarCliente($nombre, $nombreempresa, $telefono, $correo, $comentarios);
    echo 1;
  } 

  elseif ($_POST['dml'] == 'update') {
    $idcliente = $_POST['id'];
    $nombre = $_POST['nombre'];
    $nombreempresa = $_POST['nombreempresa'];
    $telefono = $_POST['telefono'];
    $correo = $_POST['correo'];
    $comentarios = $_POST['comentarios'];

    $obj_Cliente->modificarCliente($idcliente, $nombre, $nombreempresa, $telefono, $correo, $comentarios);
    echo 1;

  } elseif ($_POST['dml'] == 'delete') {
    $idcliente = $_POST['id'];
    $obj_Cliente->eliminarCliente($idcliente);
    echo 1;
  }

?>