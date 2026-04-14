<?php
require 'dbconfig.php';

$stmt = $conn->query("SELECT * FROM menu_items");
$items = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<h2>Menu Items</h2>";
echo "<table border='1' cellpadding='10'>";
echo "<tr><th>ID</th><th>Name</th><th>Price</th></tr>";

foreach ($items as $item) {
    echo "<tr>
            <td>{$item['id']}</td>
            <td>{$item['item_name']}</td>
            <td>{$item['price']}</td>
          </tr>";
}

echo "</table>";
?>