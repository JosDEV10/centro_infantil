<?php

$conexion = new mysqli("localhost", "root", "", "bella_infancia");

if ($conexion->connect_error) {
    die("Error de conexión: " . $conexion->connect_error);
}

$nombre = $_POST['nombre'];
$correo = $_POST['correo'];
$mensaje = $_POST['mensaje'];

$sql = "INSERT INTO contactos (nombre, correo, mensaje)
VALUES ('$nombre', '$correo', '$mensaje')";

if ($conexion->query($sql) === TRUE) {

    echo "
    <h2>Mensaje enviado correctamente 💜</h2>
    <a href='index.html'>Volver al inicio</a>
    ";

} else {

    echo "Error: " . $conexion->error;

}

$conexion->close();

?>