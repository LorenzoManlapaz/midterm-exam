<?php
include 'dbconfig.php';

$sql = "
SELECT 
    customers.full_name,
    orders.id AS order_id,
    orders.order_date,
    menu_items.item_name,
    order_details.quantity,
    payments.total_amount
FROM orders
JOIN customers ON customers.id = orders.customer_id
JOIN order_details ON order_details.order_id = orders.id
JOIN menu_items ON menu_items.id = order_details.menu_item_id
JOIN payments ON payments.order_id = orders.id
";

$stmt = $conn->prepare($sql);
$stmt->execute();

$results = $stmt->fetchAll(PDO::FETCH_ASSOC);

echo "<pre>";
print_r($results);
echo "</pre>";
?>