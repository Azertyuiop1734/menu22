<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'db.php';

if($conn->connect_error){
    die("Connection failed");
}

// جلب جميع الطاولات
$tables = $conn->query("SELECT * FROM restaurant_tables ORDER BY id ASC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الطاولات | أمين POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');
        body { 
            font-family: 'Cairo', sans-serif;
            background-color: #f8fafc;
        }
        
        /* ضبط المسافات للمحتوى بسبب السايد بار */
        @media (min-width: 1024px) {
            .main-content { margin-right: 18rem; }
        }

        .table-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .table-card:hover {
            transform: translateY(-12px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.08);
        }
    </style>
       <link rel="icon" type="image/png" href="logo.png">
</head>

<body class="min-h-screen">

    <?php include 'sidebar.php'; ?>

    <main class="main-content transition-all duration-300 p-4 md:p-10">
        <div class="max-w-7xl mx-auto">
            
            <div class="flex flex-col md:flex-row justify-between items-center mb-12 gap-6">
                <div class="animate__animated animate__fadeInRight text-center md:text-right">
                    <br><br>
                    <h1 class="text-4xl font-black text-gray-800 tracking-tight">نظام الطاولات</h1>
                    <p class="text-gray-500 mt-2 font-medium">إدارة وتوجيه الطلبات حسب رقم الطاولة</p>
                </div>
                
                <a href="add_table.php" class="bg-blue-600 hover:bg-blue-700 text-white px-8 py-4 rounded-2xl font-black shadow-xl shadow-blue-100 transition-all flex items-center gap-3 animate__animated animate__fadeInLeft transform hover:scale-105 active:scale-95">
                    <div class="bg-white/20 p-1 rounded-lg">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 3a1 1 0 011 1v5h5a1 1 0 110 2h-5v5a1 1 0 11-2 0v-5H4a1 1 0 110-2h5V4a1 1 0 011-1z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    إضافة طاولة جديدة
                </a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                
                <?php if($tables->num_rows > 0): ?>
                    <?php while($table = $tables->fetch_assoc()): ?>
                        
                        <div class="table-card bg-white rounded-[3rem] p-8 shadow-xl shadow-gray-100/50 border border-gray-50 flex flex-col items-center animate__animated animate__zoomIn relative overflow-hidden group">
                            
                            <div class="absolute -top-10 -right-10 w-24 h-24 bg-blue-50 rounded-full opacity-50 group-hover:scale-150 transition-transform duration-700"></div>

                            <div class="w-24 h-24 bg-gradient-to-br from-blue-50 to-blue-100 rounded-3xl flex items-center justify-center mb-6 transform group-hover:rotate-12 transition-transform shadow-inner">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-12 w-12 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                                </svg>
                            </div>

                            <div class="text-center mb-6">
                                <span class="text-gray-400 text-xs font-bold uppercase tracking-widest">رقم الطاولة</span>
                                <h3 class="text-3xl font-black text-gray-800 mt-1">
                                    <?php echo $table['table_number']; ?>
                                </h3>
                            </div>
                            
                            <div class="flex items-center gap-2 px-4 py-1.5 bg-green-50 text-green-600 rounded-full text-xs font-black mb-8">
                                <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span>
                                متاحة الآن
                            </div>

                            <a href="customer_types.php?table_id=<?php echo $table['id']; ?>" 
                               class="w-full bg-gray-900 hover:bg-blue-600 text-white py-4 rounded-[1.5rem] font-bold transition-all flex items-center justify-center gap-2 group/btn shadow-lg hover:shadow-blue-200">
                                <span>افتح القائمة</span>
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 transform group-hover/btn:translate-x-[-5px] transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                                </svg>
                            </a>

                        </div>

                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-span-full text-center py-20 bg-white rounded-[3rem] shadow-sm border-2 border-dashed border-gray-100 animate__animated animate__fadeIn">
                        <div class="bg-gray-50 w-20 h-20 rounded-full flex items-center justify-center mx-auto mb-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-gray-300" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" />
                            </svg>
                        </div>
                        <p class="text-gray-400 text-xl font-bold">لا توجد طاولات حالياً</p>
                        <p class="text-gray-300 text-sm mt-1">ابدأ بإضافة أول طاولة للمطعم</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </main>

</body>
</html>