<?php
include 'dbconfig.php';

$sql = "INSERT INTO customers (full_name, phone_number)
        VALUES (:name, :phone)";

$stmt = $conn->prepare($sql);

$name = "Juan Dela torre";
$phone = "0912 095 5484";

$stmt->bindParam(':name', $name);
$stmt->bindParam(':phone', $phone);

$stmt->execute();

echo "Customer inserted successfully!";
?>