<?php
header("Content-Type: application/json");
include 'db.php';

$method = $_SERVER['REQUEST_METHOD'];

switch($method) {
    case 'GET':
        $sql = "SELECT p.id, c.nombre AS cliente, p.producto, p.cantidad, p.fecha 
                FROM pedidos p INNER JOIN clientes c ON p.id_cliente = c.id";
        $result = $conn->query($sql);
        $pedidos = [];
        while($row = $result->fetch_assoc()) {
            $pedidos[] = $row;
        }
        echo json_encode($pedidos);
        break;

    case 'POST':
        $data = json_decode(file_get_contents("php://input"));
        $id_cliente = $data->id_cliente;
        $producto = $data->producto;
        $cantidad = $data->cantidad;

        $sql = "INSERT INTO pedidos (id_cliente, producto, cantidad) VALUES ($id_cliente, '$producto', $cantidad)";
        if($conn->query($sql) === TRUE) {
            echo json_encode(["mensaje" => "Pedido registrado con éxito"]);
        } else {
            echo json_encode(["error" => $conn->error]);
        }
        break;

    default:
        echo json_encode(["error" => "Método no soportado"]);
        break;
}
?>
