<?php
include 'db.php';
$type_id = $_GET['type_id'];

// جلب اسم النوع أولاً لاستخدامه في السلة لاحقاً
$type_res = $conn->query("SELECT name FROM types WHERE id = $type_id");
$type_data = $type_res->fetch_assoc();
$type_name = $type_data['name'];

$items = $conn->query("SELECT * FROM items WHERE type_id = $type_id");

if ($items->num_rows > 0) {
    while($row = $items->fetch_assoc()) {
        ?>
        <div onclick="addToCart(<?php echo $row['id']; ?>, '<?php echo $row['name']; ?>', <?php echo $row['price']; ?>, '<?php echo $type_name; ?>', '<?php echo $row['image']; ?>')" 
             class="bg-white p-4 rounded-[2rem] shadow-sm hover:shadow-xl transition-all cursor-pointer border border-transparent hover:border-orange-300 group">
            <div class="relative overflow-hidden rounded-2xl mb-4">
                <img src="uploads/<?php echo $row['image']; ?>" class="w-full h-32 object-cover group-hover:scale-110 transition-transform duration-500">
                <div class="absolute inset-0 bg-black/20 opacity-0 group-hover:opacity-100 transition-opacity flex items-center justify-center">
                    <span class="text-white font-black">+ إضافة</span>
                </div>
            </div>
            <h3 class="font-bold text-slate-800 mb-1"><?php echo $row['name']; ?></h3>
            <p class="text-xs text-slate-400 mb-3 line-clamp-1"><?php echo $row['details']; ?></p>
            <div class="flex justify-between items-center">
                <span class="text-orange-600 font-black"><?php echo number_format($row['price'], 2); ?></span>
                <span class="text-[10px] bg-slate-100 px-2 py-1 rounded-full text-slate-500">د.ج</span>
            </div>
        </div>
        <?php
    }
} else {
    echo '<p class="col-span-full text-center py-10">لا توجد منتجات في هذا الصنف.</p>';
}
?>