<?php
// Configuración de la base de datos
$servername = "localhost";
$username   = "root"; // usuario MySQL
$password   = ""; // contraseña MySQL
$dbname     = "raas_app"; // tu base de datos

// Crear conexión
$conn = new mysqli($servername, $username, $password, $dbname);

// Verificar conexión
if ($conn->connect_error) {
    die(json_encode(["status" => "error", "message" => "Error de conexión: " . $conn->connect_error]));
}

// Recibir datos del carrito
$data = json_decode(file_get_contents("php://input"), true);

if (!$data || !isset($data["cart"]) || count($data["cart"]) === 0) {
    echo json_encode(["status" => "error", "message" => "Carrito vacío"]);
    exit;
}

foreach ($data["cart"] as $item) {
    $name = $conn->real_escape_string($item["name"]);
    $price = (float)$item["price"];
    $image = $conn->real_escape_string($item["image"]);

    $sql = "INSERT INTO compras (nombre_producto, precio, imagen) VALUES ('$name', $price, '$image')";
    $conn->query($sql);
}

echo json_encode(["status" => "success", "message" => "Compra registrada correctamente"]);

$conn->close();
?>
