<?php

include "db.php";

$data = json_decode(file_get_contents("php://input"), true);

$fullname = $conn->real_escape_string($data["fullname"]);
$email = $conn->real_escape_string($data["email"]);
$password = $conn->real_escape_string($data["password"]);

$check = "SELECT * FROM users WHERE email='$email'";
$result = $conn->query($check);

if($result->num_rows > 0){

    echo json_encode([
        "status" => "error",
        "message" => "Email already exists"
    ]);

} else {

    $sql = "INSERT INTO users(fullname, email, password, account_type)
            VALUES('$fullname','$email','$password','customer')";

    if($conn->query($sql)){

        echo json_encode([
            "status" => "success",
            "message" => "Account created"
        ]);

    } else {

        echo json_encode([
            "status" => "error",
            "message" => "Database error"
        ]);

    }

}

?>