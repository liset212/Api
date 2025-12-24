<?php
header("Content-Type: application/json");
include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $sql = "SELECT * FROM clientes";
        $result = $conn->query($sql);
        $clientes = [];
        while($row = $result->fetch_assoc()) {
            $clientes[] = $row;
        }
        echo json_encode($clientes);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        $nombre = $data->nombre;
        $correo = $data->correo;
        $telefono = $data->telefono;

        $sql = "INSERT INTO clientes (nombre, correo, telefono) VALUES ('$nombre', '$correo', '$telefono')";
        if($conn->query($sql) === TRUE) {
            echo json_encode(["mensaje" => "Cliente creado correctamente"]);
        } else {
            echo json_encode(["error" => $conn->error]);
        }
        break;

    default:
        echo json_encode(["error" => "Método no soportado"]);
        break;
}
?>
