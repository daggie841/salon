<?php
require_once("../db/config.php");

try {

    $sql = "SELECT 
                categories.name AS category_name,
                services.id,
                services.name,
                services.price,
                services.duration
            FROM services
            JOIN categories ON services.category_id = categories.id
            ORDER BY categories.id";

    $stmt = $pdo->prepare($sql);
    $stmt->execute();

    $services = $stmt->fetchAll();

    header('Content-Type: application/json');
    echo json_encode($services);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode(["error" => "Failed to fetch services"]);
}