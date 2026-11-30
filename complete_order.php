<?php
if(isset($_POST['id'])) {
    $id = intval($_POST['id']); 
    $action = isset($_POST['action']) ? $_POST['action'] : 'complete'; // استلام نوع العملية
    include 'db.php';
    
    $conn->set_charset("utf8mb4");

    if ($action === 'cancel') {
        // حالة الإلغاء: حذف مباشر من جدول الطلبات
        $stmtDelete = $conn->prepare("DELETE FROM orders WHERE id = ?");
        $stmtDelete->bind_param("i", $id);
        if($stmtDelete->execute()) {
            echo "success";
        } else {
            echo "error_on_delete";
        }
    } else {
        // حالة الإتمام: أرشفة ثم حذف (كودك الأصلي)
        $archiveSql = "INSERT INTO order_archive (item_name, price, type_name, image, quantity, table_id, order_status, order_date)
                       SELECT item_name, price, type_name, image, quantity, table_id, 'completed', order_date 
                       FROM orders WHERE id = ?";

        $stmtArchive = $conn->prepare($archiveSql);
        $stmtArchive->bind_param("i", $id);

        if($stmtArchive->execute()) {
            $stmtDelete = $conn->prepare("DELETE FROM orders WHERE id = ?");
            $stmtDelete->bind_param("i", $id);
            if($stmtDelete->execute()) {
                echo "success";
            } else {
                echo "error_on_delete";
            }
        } else {
            echo "error_on_archive";
        }
        $stmtArchive->close();
    }

    if(isset($stmtDelete)) $stmtDelete->close();
    $conn->close();
}
?>