<?php
include 'dbconfig.php';

$id = 3;

try {
    // delete child records first
    $stmt = $conn->prepare("DELETE FROM orders WHERE customer_id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    // then delete customer
    $stmt = $conn->prepare("DELETE FROM customers WHERE id = :id");
    $stmt->bindParam(':id', $id);
    $stmt->execute();

    echo "Deleted successfully!";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>