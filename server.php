<?php
header("Content-Type: application/json");
error_reporting(E_ALL);
ini_set('display_errors',1);

$data = json_decode(file_get_contents("php://input"), true);

if (!$data) {
    echo json_encode(["success" => false, "message" => "Donnees invalides"]);
    exit;
}

$name = trim($data["name"]);
$phone = trim($data["phone"]);
$quantity = intval($data["quantity"]);
$cafe = trim($data["cafe"]);
$address = trim($data["address"]);

if (!$name || !$phone || !$quantity || !$cafe || !$address) {
    echo json_encode(["success" => false, "message" => "Veuillez remplir tous les champs!"]);
    exit;
}

if (!preg_match("/^[0-9]{10}$/", $phone)) {
    echo json_encode(["success" => false, "message" => "Numero de telephone incorrect"]);
    exit;
}

$conn = mysqli_connect("localhost", "root", "", "cafe_db");
if (!$conn) {
    echo json_encode(["success" => false, "message" => "Echec de la connexion a la base de donnees"]);
    exit;
}

$sql = "INSERT INTO commandes (name, phone, quantity, cafe, address) VALUES (?, ?, ?, ?, ?)";
$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "ssiss", $name, $phone, $quantity, $cafe, $address);

if (mysqli_stmt_execute($stmt)) {
    echo json_encode(["success" => true]);
} else {
    echo json_encode(["success" => false, "message" => mysqli_error($conn)]);
}
