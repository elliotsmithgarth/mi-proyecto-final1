<?php
session_start();

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "raas_app";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
  die("Conexión fallida: " . $conn->connect_error);
}

$correo = $_POST['correo'];
$contrasena = $_POST['contrasena'];

$sql = "SELECT * FROM usuarios WHERE correo = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $correo);
$stmt->execute();
$resultado = $stmt->get_result();

if ($usuario = $resultado->fetch_assoc()) {
  if (password_verify($contrasena, $usuario['contrasena'])) {
    $_SESSION['usuario'] = $usuario['nombre'];
    echo "✅ Bienvenido, " . $usuario['nombre'] . ". <a href='opcionesdecomida.html'>Ir al menú</a>";
  } else {
    echo "❌ Contraseña incorrecta. <a href='login.html'>Intentar de nuevo</a>";
  }
} else {
  echo "❌ Usuario no encontrado. <a href='registrarme.html'>Registrarse</a>";
}

$stmt->close();
$conn->close();
?>
