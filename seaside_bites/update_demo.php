<?php
include 'dbconfig.php';

$sql = "UPDATE customers 
        SET full_name = :name, phone_number = :phone 
        WHERE id = :id";

$stmt = $conn->prepare($sql);

$id = 1;
$name = "Updated Name";
$phone = "09999999999";

$stmt->bindParam(':id', $id);
$stmt->bindParam(':name', $name);
$stmt->bindParam(':phone', $phone);

$stmt->execute();

echo "Updated successfully!";
?>