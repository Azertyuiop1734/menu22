<?php
include 'db.php';
$orders = $conn->query("SELECT * FROM orders ORDER BY id DESC");

if($orders->num_rows == 0) {
    echo '<div class="col-span-full bg-white/50 p-8 rounded-[2rem] text-center border-2 border-dashed border-slate-300">
            <p class="text-lg font-bold text-slate-500">لا توجد طلبات حالياً ☕</p>
          </div>';
}

while($row = $orders->fetch_assoc()) {
    $imagePath = "uploads/" . $row['image']; 
    
    // حساب السعر (تأكد أن أسماء الأعمدة مطابقة لقاعدتك)
    $unit_price = isset($row['price']) ? $row['price'] : 0;
    $total_item_price = isset($row['total_price']) ? $row['total_price'] : ($unit_price * $row['quantity']);
?>
<div id="order-<?php echo $row['id']; ?>" class="bg-white rounded-2xl shadow-sm border border-slate-200 hover:shadow-md transition-all overflow-hidden">
    
    <div class="print-target p-3"> <div class="text-center border-b border-dashed border-slate-300 pb-2 mb-2">
            <h2 class="text-lg font-black text-slate-800">فاتورة طلب #<?php echo $row['id']; ?></h2>
            <div class="flex justify-between text-[10px] font-bold text-slate-500 mt-1">
                <span>طاولة: <?php echo $row['table_id']; ?></span>
                <span><?php echo date('H:i'); ?></span>
            </div>
        </div>

        <div class="flex gap-2 items-center mb-2">
            <img src="<?php echo $imagePath; ?>" class="w-10 h-10 object-cover rounded-lg no-print-thermal">
            <div class="flex-grow">
                <h3 class="text-sm font-bold text-slate-800 leading-tight"><?php echo $row['item_name']; ?></h3>
                <p class="text-[10px] text-slate-400"><?php echo $row['type_name']; ?></p>
            </div>
        </div>

        <div class="ticket-body pt-2 space-y-1 border-t border-slate-100">
            <div class="flex justify-between text-xs">
                <span class="text-slate-500">الكمية:</span>
                <span class="font-bold">× <?php echo $row['quantity']; ?></span>
            </div>
            <div class="flex justify-between items-center bg-slate-100 p-2 rounded-md mt-1">
                <span class="text-[10px] font-bold text-slate-700">الإجمالي:</span>
                <span class="text-sm font-black text-slate-900"><?php echo number_format($total_item_price, 2); ?> د.ج</span>
            </div>
        </div>
    </div>
    
    <div class="px-3 pb-3">
       <div class="px-3 pb-3 space-y-2">
    <button onclick="completeOrder(<?php echo $row['id']; ?>)" 
            class="w-full bg-green-600 hover:bg-green-700 text-white font-bold py-2 rounded-xl text-xs transition-all active:scale-95 shadow-sm">
        ✅ إتمام وطباعة
    </button>

    <div class="grid grid-cols-2 gap-2">
        <button onclick="finishWithoutPrint(<?php echo $row['id']; ?>)" 
                class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2 rounded-xl text-[10px] transition-all">
            إتمام بدون طباعة
        </button>

        <button onclick="cancelOrder(<?php echo $row['id']; ?>)" 
                class="bg-red-500 hover:bg-red-600 text-white font-bold py-2 rounded-xl text-[10px] transition-all">
            إلغاء الطلب
        </button>
    </div>
</div>
    </div>
</div>
<?php } ?>