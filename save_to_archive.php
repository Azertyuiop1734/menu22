<?php
include 'db.php';

if (isset($_POST['cart'])) {
    $cart = json_decode($_POST['cart'], true);
    $table_id = intval($_POST['table_id']);
    $order_date = date('Y-m-d H:i:s');
    $archived_at = date('Y-m-d H:i:s');

    $stmt = $conn->prepare("INSERT INTO order_archive (item_name, price, type_name, image, quantity, table_id, order_status, order_date, archived_at) VALUES (?, ?, ?, ?, ?, ?, 'completed', ?, ?)");

    foreach ($cart as $item) {
        $item_name = $item['name'];
        $price = $item['price'];
        $type_name = $item['type_name'];
        $image = $item['image'];
        $qty = $item['qty'];
        
        $stmt->bind_param("sdssisss", $item_name, $price, $type_name, $image, $qty, $table_id, $order_date, $archived_at);
        $stmt->execute();
    }

    echo "success";
    $stmt->close();
    $conn->close();
}
?>