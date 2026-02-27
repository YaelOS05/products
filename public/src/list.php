<?php
    error_reporting(E_ALL);
    ini_set('display_errors', 1);

    header('Content-Type: application/json');

    require "./conection.php";
    $pdo = connect();

    $stmt = $pdo->query(" SELECT 
        BIN_TO_UUID(id) as id,
        product,
        price,
        stock,
        provider
    FROM products");

    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode($products);