<?php
$firstname = $_POST["a"];
$lastname = $_POST["b"];
$dateofbirth = $_POST["c"];
$email = $_POST["d"];
$mobile = $_POST["e"];

$host = "localhost";
$user = "root";
$password = "";
$database = "registration.database";
$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("CONNECTION FAILED: ". mysqli_connect_error());
}
else {
    $SELECT = "SELECT EmailID, MobileNumber FROM registration WHERE EmailID=? OR MobileNumber=? LIMIT 1";
    $INSERT = "INSERT INTO registration (firstName, lastName, DateofBirth, EmailID, MobileNumber) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($SELECT);
    $stmt->bind_param("ss", $email, $mobile);
    $stmt->execute();
    $stmt->store_result();
    $rnum = $stmt->num_rows;
    if ($rnum == 0) {
        $stmt->close();
        $stmt = $conn->prepare($INSERT);
        $stmt->bind_param("sssss", $firstname, $lastname, $dateofbirth, $email, $mobile) ;
        $stmt->execute();
        echo "SUBMITTED SUCCESSFULLLY";
    }
    else {
        echo "THIS EMAIL OR MOBILE NUMBER IS ALREADY REGISTERED";
    }
    $stmt->close();
    $conn->close();
}
?>