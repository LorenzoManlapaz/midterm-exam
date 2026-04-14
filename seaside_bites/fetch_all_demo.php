<?php
include 'dbconfig.php';

$stmt = $conn->prepare("SELECT * FROM customers");
$stmt->execute();

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($results);
echo "</pre>";
?>