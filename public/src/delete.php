<?php
    require "./conection.php";

    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['id'])) {
        echo json_encode(["error" => "ID no recibido"]);
        exit;
    }

    $pdo = connect();

    $stmt = $pdo->prepare("DELETE FROM products WHERE id = UUID_TO_BIN(?)");
    $stmt->execute([$data['id']]);

    echo json_encode(["message" => "Product deleted"]);
?>