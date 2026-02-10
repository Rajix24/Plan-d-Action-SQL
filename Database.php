<?php

function database(){
    try {
        $conn = new PDO("mysql:host=127.0.0.1;dbname=plan_action", "root", "");
        $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        // echo "database are connected";
    } catch (Exception $e) {
        echo "database are note connected ".$e->getMessage();
    }
    return $conn;
}