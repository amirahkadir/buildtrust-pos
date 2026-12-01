<?php

include '../config/db.php';

$query = "SELECT * FROM suppliers ORDER BY nama_supplier ASC";
$stmt = $pdo->query($query);

$data = $stmt->fetchAll(PDO::FETCH_ASSOC);

header('Content-Type: application/json');
echo json_encode($data);