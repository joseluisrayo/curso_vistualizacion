<?php
include("config.php");

$usuario = $_POST['usuario'];
$clave   = $_POST['clave'];

$sql = "SELECT * FROM usuario WHERE usuario=? AND clave=?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $usuario, $clave);
$stmt->execute();

$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "Bienvenido al sistema de virtualizacion Upeu";
} else {
    echo "Usuario o contraseña incorrectos";
}
?>