<?php
function connect(){
    $host = "127.0.0.1";
    $db = "products_db";
    $user = "root";
    $pass = "OSar.15*";
    $port=3307;

    try{
        return new PDO("mysql:
            host=$host;
            port=$port;
            dbname=$db;
            charset=utf8",
        $user,
        $pass,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
        echo "Successfull conection";
    }catch(PDOException $e){
        echo "Error: " . $e->getMessage();
    }
}