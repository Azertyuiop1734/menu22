<?php
include 'db.php';

// تأمين الاتصال
$conn->set_charset("utf8mb4");

if($conn->connect_error){
    die("Connection failed");
}

// 1. جلب معرف الطاولة من الرابط
$table_id = isset($_GET['table_id']) ? intval($_GET['table_id']) : 0;

// 2. القيمة الافتراضية في حال لم يجد الطاولة
$table_number = "---";

// 3. الجلب الصحيح من جدول restaurant_tables
if ($table_id > 0) {
    // استخدمنا اسم الجدول والحقل كما في الصورة التي أرسلتها
    $table_res = $conn->query("SELECT table_number FROM restaurant_tables WHERE id = $table_id");
    
    if ($table_res && $table_res->num_rows > 0) {
        $row_t = $table_res->fetch_assoc();
        $table_number = $row_t['table_number'];
    } else {
        // إذا لم يجد السجل، نعرض الرقم الموجود في الرابط كاحتياط
        $table_number = $table_id;
    }
}

// 4. جلب الأنواع
$types = $conn->query("SELECT * FROM types ORDER BY id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>قائمة الطعام الملكية</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
       <link rel="icon" type="image/png" href="logo.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');
        body { 
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #fdfcfb 0%, #e2d1c3 100%);
            background-attachment: fixed;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        .tap-effect:active { transform: scale(0.95); transition: 0.1s; }
        ::-webkit-scrollbar { display: none; }
    </style>
</head>

<body class="pb-24">

    <header class="sticky top-0 z-50 glass-card px-6 py-4 rounded-b-[2rem] shadow-lg mb-6">
        <div class="flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-12 h-12 bg-orange-500 rounded-2xl flex items-center justify-center shadow-lg shadow-orange-200">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-xl font-black text-gray-800 tracking-tight">قائمة المأكولات</h1>
                    <p class="text-[10px] text-orange-600 font-bold uppercase">بكل حب من مطبخنا</p>
                </div>
            </div>
            
            <div class="flex flex-col items-end">
                <span class="text-[10px] text-gray-400 font-bold uppercase">رقم الطاولة</span>
                <span class="text-lg font-black text-gray-800 bg-white px-3 py-1 rounded-xl border border-gray-100 italic">
                    <?php echo htmlspecialchars($table_number); ?>
                </span>
            </div>
        </div>
    </header>

    <main class="px-5">
        <div class="mb-8 animate__animated animate__fadeIn">
            <h2 class="text-2xl font-black text-gray-800">مرحباً بك ✨</h2>
            <p class="text-gray-500 text-sm mt-1">اختر قسمك المفضل لبدء الطلب</p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php if($types && $types->num_rows > 0): ?>
                <?php while($row = $types->fetch_assoc()): ?>
                    <a href="customer_items.php?type_id=<?php echo $row['id']; ?>&table_id=<?php echo $table_id; ?>" 
                       class="tap-effect group relative h-72 rounded-[2.5rem] overflow-hidden shadow-2xl animate__animated animate__fadeInUp">
                        
                        <img src="uploads/<?php echo $row['image']; ?>" 
                             class="absolute inset-0 w-full h-full object-cover transition-transform duration-700 group-hover:scale-110"
                             alt="<?php echo $row['name']; ?>">
                        
                        <div class="absolute inset-0 bg-gradient-to-t from-black/90 via-black/30 to-transparent"></div>

                        <div class="absolute bottom-0 right-0 left-0 p-6 flex justify-between items-end">
                            <div>
                                <h3 class="text-2xl font-black text-white drop-shadow-lg"><?php echo $row['name']; ?></h3>
                                <div class="flex items-center gap-1 mt-2">
                                    <span class="h-1 w-8 bg-orange-500 rounded-full"></span>
                                    <span class="text-[10px] text-gray-200 font-bold tracking-widest uppercase">اكتشف الأطباق</span>
                                </div>
                            </div>
                            
                            <div class="w-12 h-12 bg-white/20 backdrop-blur-md rounded-full flex items-center justify-center border border-white/30 text-white group-hover:bg-orange-500 transition-all duration-300">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M15 19l-7-7 7-7" />
                                </svg>
                            </div>
                        </div>
                    </a>
                <?php endwhile; ?>
            <?php else: ?>
                <p class="text-center col-span-full text-gray-400 font-bold">لا توجد أقسام حالياً</p>
            <?php endif; ?>
        </div>
    </main>

    <div class="fixed bottom-6 left-6 right-6 h-16 glass-card rounded-[2rem] shadow-2xl flex items-center justify-around px-6 z-50">
        <a href="tables_list1.php" class="p-3 text-gray-400 hover:text-orange-500 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
            </svg>
        </a>
        <button onclick="window.location.reload()" class="p-3 text-gray-400 hover:text-orange-500 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-7 w-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
            </svg>
        </button>
    </div>

</body>
</html>