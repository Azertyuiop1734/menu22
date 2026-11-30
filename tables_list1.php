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
    <title>اختيار الطاولة | أمين POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');
        
        body { 
            font-family: 'Cairo', sans-serif;
            background-color: #fcfaf8;
            background-image: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 86c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zm66-3c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zm-46-43c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zm10-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23f97316' fill-opacity='0.05' fill-rule='evenodd'/%3E%3C/svg%3E");
        }

        .hero-gradient {
            background: linear-gradient(180deg, rgba(249, 115, 22, 0.1) 0%, rgba(255, 255, 255, 0) 100%);
        }

        .table-card {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }

        .table-card:hover {
            transform: translateY(-10px);
        }

        .table-icon-container {
            width: 80px;
            height: 80px;
            background: #fff;
            border-radius: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 15px 35px rgba(249, 115, 22, 0.1);
            position: relative;
            z-index: 10;
        }

        .btn-order {
            position: relative;
            overflow: hidden;
            transition: all 0.3s ease;
        }

        .btn-order::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 0;
            height: 0;
            background: rgba(255,255,255,0.2);
            border-radius: 50%;
            transform: translate(-50%, -50%);
            transition: width 0.6s, height 0.6s;
        }

        .btn-order:hover::after {
            width: 300px;
            height: 300px;
        }
    </style>
       <link rel="icon" type="image/png" href="logo.png">
</head>

<body class="min-h-screen">

    <header class="hero-gradient pt-12 pb-6 px-6 text-center">
        <div class="animate__animated animate__fadeIn">
            <div class="inline-flex items-center justify-center w-20 h-20 bg-orange-500 rounded-3xl mb-6 shadow-lg shadow-orange-200">
                <i class="fas fa-utensils text-3xl text-white"></i>
            </div>
            <h1 class="text-4xl md:text-5xl font-black text-gray-800 mb-2">
                نظام <span class="text-orange-500">أمين</span> للخدمة
            </h1>
            <p class="text-gray-500 font-medium tracking-wide">اختر طاولة الزبون لبدء تجربة طعام لا تُنسى</p>
        </div>
    </header>

    <main class="p-6 md:p-12">
        <div class="max-w-7xl mx-auto">
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
                
                <?php if($tables->num_rows > 0): ?>
                    <?php while($table = $tables->fetch_assoc()): ?>
                        
                        <div class="table-card relative group">
                            <div class="flex justify-center -mb-10 relative z-20">
                                <div class="table-icon-container group-hover:bg-orange-500 group-hover:text-white transition-all duration-300 border-2 border-orange-50">
                                    <i class="fas fa-chair text-3xl opacity-20 absolute top-2 right-2"></i>
                                    <span class="text-3xl font-black group-hover:scale-110 transition-transform">
                                        <?php echo $table['table_number']; ?>
                                    </span>
                                </div>
                            </div>

                            <div class="bg-white rounded-[2.5rem] p-8 pt-14 shadow-xl shadow-gray-200/50 border border-transparent group-hover:border-orange-200 transition-all">
                                <div class="text-center mb-6">
                                    <h3 class="text-lg font-bold text-gray-800">طاولة الضيافة</h3>
                                    <div class="flex items-center justify-center gap-2 mt-1 text-gray-400 text-sm">
                                        <i class="fas fa-users text-xs"></i>
                                       
                                    </div>
                                </div>

                                <div class="flex justify-center mb-6">
                                    <span class="flex items-center gap-2 px-4 py-1.5 bg-green-50 text-green-600 rounded-full text-xs font-bold ring-1 ring-green-100">
                                        <span class="relative flex h-2 w-2">
                                          <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                                          <span class="relative inline-flex rounded-full h-2 w-2 bg-green-500"></span>
                                        </span>
                                        جاهزة للاستقبال
                                    </span>
                                </div>

                                <a href="customer_types.php?table_id=<?php echo $table['id']; ?>" 
                                   class="btn-order flex items-center justify-center gap-3 w-full bg-gray-900 group-hover:bg-orange-500 text-white py-4 rounded-2xl font-bold shadow-lg shadow-gray-200 group-hover:shadow-orange-200">
                                    <span>فتح طلب جديد</span>
                                    <i class="fas fa-arrow-left text-sm group-hover:-translate-x-1 transition-transform"></i>
                                </a>
                            </div>
                        </div>

                    <?php endwhile; ?>
                <?php else: ?>
                    <div class="col-span-full flex flex-col items-center justify-center py-20 bg-white rounded-[3rem] border-2 border-dashed border-gray-200">
                        <img src="https://cdn-icons-png.flaticon.com/512/5029/5029236.png" class="w-32 h-32 opacity-20 mb-6" alt="Empty">
                        <h3 class="text-2xl font-bold text-gray-400">لا يوجد طاولات مضافة</h3>
                        <p class="text-gray-300 mt-2">توجه للوحة التحكم لإعداد صالة الطعام</p>
                    </div>
                <?php endif; ?>

            </div>
        </div>
    </main>

    <footer class="text-center py-8 text-gray-400 text-sm">
        <p>© 2024 أمين POS - نظام إدارة المطاعم الذكي</p>
    </footer>

    <script>
        // أنيميشن عند تحميل الصفحة لتظهر الطاولات الواحدة تلو الأخرى
        document.querySelectorAll('.table-card').forEach((card, index) => {
            card.style.opacity = '0';
            setTimeout(() => {
                card.classList.add('animate__animated', 'animate__backInUp');
                card.style.opacity = '1';
            }, index * 100);
        });
    </script>

</body>
</html>