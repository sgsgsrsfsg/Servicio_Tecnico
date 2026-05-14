<?php
// 1. Llamamos al archivo de conexión (como si pegáramos su código aquí)
include 'conn.php';

// 2. Verificamos que alguien realmente haya presionado el botón de enviar (POST)
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // 3. Capturamos los datos que vienen del formulario HTML
    $nombre = $_POST['nombre'];
    $correo = $_POST['correo'];
    $telefono = $_POST['telefono'];
    $tipo_servicio = $_POST['tipo_servicio'];
    $marca = $_POST['marca'];
    $modelo = $_POST['modelo'];
    $descripcion = $_POST['descripcion'];

    // 4. Preparamos la orden SQL para insertar los datos
    $sql = "INSERT INTO solicitudes (nombre, correo, telefono, tipo_servicio, marca, modelo, descripcion) 
            VALUES ('$nombre', '$correo', '$telefono', '$tipo_servicio', '$marca', '$modelo', '$descripcion')";

    // 5. Ejecutamos la orden y revisamos si salió bien
    if ($conexion->query($sql) === TRUE) {
        // Si se guardó, mostramos una alerta y regresamos al index
        echo "<script>
                alert('¡Requerimiento registrado con éxito en la base de datos!');
                window.location.href = 'index.html';
              </script>";
    } else {
        // Si algo falla, mostramos el error
        echo "Error al registrar la solicitud: " . $conexion->error;
    }
}

// 6. Cerramos la conexión para liberar memoria
$conexion->close();
?>