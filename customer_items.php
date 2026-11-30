<?php
include 'db.php';

if($conn->connect_error){
    die("Connection failed");
}

// استقبال رقم الطاولة ونوع الصنف
$table_id = $_GET['table_id'] ?? 0;
$type_id = $_GET['type_id'] ?? 0;

// جلب اسم النوع للعرض
$type_query = $conn->query("SELECT name FROM types WHERE id = $type_id");
$type_data = $type_query->fetch_assoc();
$type_name = $type_data['name'] ?? 'الأطباق';

// جلب الأطباق التابعة لهذا النوع
$items = $conn->query("SELECT * FROM items WHERE type_id = $type_id ORDER BY id DESC");

// معالجة إضافة الطلب عند الإرسال عبر AJAX
if(isset($_POST['action']) && $_POST['action'] == 'add_order'){
    $item_name = $_POST['item_name'];
    $price = $_POST['price'];
    $t_name = $_POST['type_name'];
    $img = $_POST['image'];
    $qty = $_POST['quantity'];
    $t_id = $_POST['table_id'];

    $stmt = $conn->prepare("INSERT INTO orders (item_name, price, type_name, image, quantity, table_id) VALUES (?, ?, ?, ?, ?, ?)");
    $stmt->bind_param("sdssii", $item_name, $price, $t_name, $img, $qty, $t_id);
    
    if($stmt->execute()){
        echo "success";
    } else {
        echo "error";
    }
    exit;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
       <link rel="icon" type="image/png" href="logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $type_name; ?></title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');
        body { font-family: 'Cairo', sans-serif; background-color: #fdfdfc; }
        .item-card { transition: all 0.3s ease; }
        .item-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body class="pb-20">

    <header class="bg-white/80 backdrop-blur-md sticky top-0 z-50 p-5 shadow-sm flex justify-between items-center">
        <a href="customer_types.php?table_id=<?php echo $table_id; ?>" class="text-gray-600">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" />
            </svg>
        </a>
        <h1 class="text-xl font-black text-gray-800"><?php echo $type_name; ?></h1>
        <div class="w-6"></div> </header>

    <div class="p-5 grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        
        <?php if($items->num_rows > 0): ?>
            <?php while($item = $items->fetch_assoc()): ?>
                
                <div class="item-card bg-white rounded-[2rem] overflow-hidden shadow-lg border border-gray-50 animate__animated animate__fadeInUp">
                    <div class="h-52 relative">
                        <img src="uploads/<?php echo $item['image']; ?>" class="w-full h-full object-cover">
                        <div class="absolute top-4 left-4 bg-orange-500 text-white px-4 py-1 rounded-full font-bold shadow-lg">
                            <?php echo $item['price']; ?> DA
                        </div>
                    </div>

                    <div class="p-6">
                        <h3 class="text-xl font-black text-gray-800 mb-2"><?php echo $item['name']; ?></h3>
                        <p class="text-gray-500 text-sm leading-relaxed mb-6 h-10 overflow-hidden">
                            <?php echo $item['details']; ?>
                        </p>

                        <button onclick="openOrderModal('<?php echo $item['name']; ?>', <?php echo $item['price']; ?>, '<?php echo $type_name; ?>', '<?php echo $item['image']; ?>')" 
                                class="w-full bg-gray-900 text-white py-4 rounded-2xl font-bold flex items-center justify-center gap-2 active:scale-95 transition-all">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6" />
                            </svg>
                            اطلب الآن
                        </button>
                    </div>
                </div>

            <?php endwhile; ?>
        <?php else: ?>
            <p class="col-span-full text-center py-20 text-gray-400 font-bold italic">لا توجد أطباق في هذا القسم حالياً..</p>
        <?php endif; ?>

    </div>

    <script>
    function openOrderModal(name, price, type, image) {
        Swal.fire({
            title: '<span class="font-black text-2xl">كم حبة تريد؟</span>',
            html: `
                <div class="text-orange-600 font-bold mb-4">${name}</div>
                <input type="number" id="swal-input-qty" class="swal2-input text-center" value="1" min="1">
            `,
            confirmButtonText: 'إضافة للطلب',
            confirmButtonColor: '#ea580c',
            showCancelButton: true,
            cancelButtonText: 'إلغاء',
            preConfirm: () => {
                const qty = document.getElementById('swal-input-qty').value;
                if (!qty || qty < 1) {
                    Swal.showValidationMessage('يرجى إدخال كمية صحيحة');
                }
                return qty;
            }
        }).then((result) => {
            if (result.isConfirmed) {
                // إرسال البيانات عبر AJAX دون تحديث الصفحة
                $.ajax({
                    url: 'customer_items.php',
                    method: 'POST',
                    data: {
                        action: 'add_order',
                        item_name: name,
                        price: price,
                        type_name: type,
                        image: image,
                        quantity: result.value,
                        table_id: <?php echo $table_id; ?>
                    },
                    success: function(response) {
                        if(response === 'success') {
                            Swal.fire({
                                icon: 'success',
                                title: 'تمت الإضافة!',
                                text: 'تم إرسال طلبك للمطبخ بنجاح',
                                timer: 2000,
                                showConfirmButton: false
                            });
                        } else {
                            Swal.fire('خطأ!', 'فشل تسجيل الطلب', 'error');
                        }
                    }
                });
            }
        });
    }
    </script>

</body>
</html>