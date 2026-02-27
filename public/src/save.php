<?php
    require "./conection.php";

    $data = json_decode(file_get_contents("php://input"), true);

    $pdo = connect();

    $id = random_bytes(16);
    $sql = "INSERT INTO products (id, product, price, stock, provider) VALUES(?, ?, ?, ?, ?)";
    $stmt = $pdo->prepare($sql);
    $stmt->execute([$id, $data['product'], $data['price'], $data['stock'], $data['provider']]);

    echo json_encode(["message" => "Usuario Guardado"]);