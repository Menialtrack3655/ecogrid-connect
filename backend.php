<?php

ini_set('display_errors', 1);
error_reporting(E_ALL);

$conn = new mysqli("localhost", "root", "", "ecogrid");

if ($conn->connect_error) {
  die("Error de conexión a la BD: " . $conn->connect_error);
}

/* DEFINIR ACTION */
$action = isset($_GET['action']) ? $_GET['action'] : '';

/* ELIMINAR OFERTA */
if ($action == "eliminar") {
  $id = $_GET['id'];
  $conn->query("DELETE FROM oferta WHERE id_oferta = $id");
  echo "Oferta eliminada";
}

/* MODIFICAR OFERTA */
if ($action == "modificar") {
  $id = $_GET['id'];
  $precio = $_POST['precio'];
  $conn->query("UPDATE oferta SET precio = $precio WHERE id_oferta = $id");
  echo "Oferta modificada";
}

/* COMPRAR OFERTA */
if ($action == "comprar") {
  $id_oferta = $_POST['id_oferta'];
  $total = $_POST['total'];
  $conn->query("INSERT INTO transaccion (fecha, total, id_oferta)
                VALUES (CURDATE(), $total, $id_oferta)");
  echo "Compra registrada";
}

/* CALIFICAR TRANSACCIÓN */
if ($action == "calificar") {
  $estrellas = $_POST['estrellas'];
  $conn->query("INSERT INTO calificacion (estrellas, id_transaccion)
                VALUES ($estrellas, 1)");
  echo "Calificación guardada";
}

/* VER TRANSACCIONES (ADMIN) */
if ($action == "transacciones") {
  $res = $conn->query("SELECT * FROM transaccion");
  echo json_encode($res->fetch_all(MYSQLI_ASSOC));
}

if ($action == "ofertas") {
  $res = $conn->query("SELECT id_oferta, kwh, precio FROM oferta");
  echo json_encode($res->fetch_all(MYSQLI_ASSOC));
}

/* PUBLICAR OFERTA */
if ($action == "publicar") {
  $kwh = $_POST['kwh'];
  $precio = $_POST['precio'];
  $horario = $_POST['horario'];

  $conn->query("INSERT INTO oferta (kwh, precio, horario)
                VALUES ($kwh, $precio, '$horario')");

  echo "Oferta publicada correctamente";
}


?>
