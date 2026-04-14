<?php
include 'dbconfig.php';

$stmt = $conn->prepare("SELECT * FROM customers");
$stmt->execute();

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Customers</title>
</head>
<body>

<h2>Customer List</h2>

<table border="1">
    <tr>
        <th>ID</th>
        <th>Full Name</th>
        <th>Phone Number</th>
    </tr>

    <?php foreach ($results as $row): ?>
    <tr>
        <td><?php echo $row['id']; ?></td>
        <td><?php echo $row['full_name']; ?></td>
        <td><?php echo $row['phone_number']; ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>