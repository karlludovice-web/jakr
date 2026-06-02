<?php

session_start();
include "db.php";

header("Content-Type: application/json");

$data = json_decode(file_get_contents("php://input"), true);

if(!$data){

    echo json_encode([
        "status" => "error",
        "message" => "No data received"
    ]);

    exit;
}

$email = $conn->real_escape_string($data["email"]);
$password = $conn->real_escape_string($data["password"]);
$type = $conn->real_escape_string($data["accountType"]);

/* =========================
   ADMIN LOGIN
========================= */

if($type == "admin"){

    if($email == "admin1@gmail.com" && $password == "admin"){

        $_SESSION['admin'] = true;

        echo json_encode([
            "status" => "success",
            "type" => "admin"
        ]);

    } else {

        echo json_encode([
            "status" => "error",
            "message" => "Invalid admin account"
        ]);

    }

    exit;
}

/* =========================
   CUSTOMER LOGIN
========================= */

$sql = "SELECT * FROM users
        WHERE email='$email'
        AND password='$password'";

$result = $conn->query($sql);

if($result && $result->num_rows > 0){

    $user = $result->fetch_assoc();

    $_SESSION['users_id'] = $user['users_id'];
    $_SESSION['fullname'] = $user['fullname'];

    echo json_encode([
        "status" => "success",
        "type" => "customer",
        "users_id" => $user['users_id']
    ]);

} else {

    echo json_encode([
        "status" => "error",
        "message" => "Invalid customer account"
    ]);

}

?>