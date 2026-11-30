<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'db.php';

if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $conn->query("DELETE FROM types WHERE id=".intval($id));
    header("Location: types.php");
    exit();
}

$types = $conn->query("SELECT * FROM types");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة قائمة الطعام | مطعمك المميز</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');
        
        body { 
            font-family: 'Cairo', sans-serif;
            background-color: #fdfdfc;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Cg fill='%2g0a0800' fill-opacity='0.03'%3E%3Cpath fill-rule='evenodd' d='M11 0c3 0 5.6 1.6 7 4.1C19.4 1.6 22 0 25 0h8v8c0 3-1.6 5.6-4.1 7 2.5 1.4 4.1 4 4.1 7v8h-8c-3 0-5.6-1.6-7-4.1C15.6 28.4 13 30 10 30H2v-8c0-3 1.6-5.6 4.1-7C3.6 13.6 2 11 2 8V0h9zm1 2v6c0 1.7-1.3 3-3 3s-3-1.3-3-3V2h6zm18 0v6c0 1.7-1.3 3-3 3s-3-1.3-3-3V2h6zM2 12h6c1.7 0 3 1.3 3 3s-1.3 3-3 3H2v-6zm18 0h6c1.7 0 3 1.3 3 3s-1.3 3-3 3h-6v-6zm20 6h6c1.7 0 3 1.3 3 3s-1.3 3-3 3h-6v-6zM2 20h6c1.7 0 3 1.3 3 3s-1.3 3-3 3H2v-6zm18 0h6c1.7 0 3 1.3 3 3s-1.3 3-3 3h-6v-6zM2 28h6c1.7 0 3 1.3 3 3s-1.3 3-3 3H2v-6zm18 0h6c1.7 0 3 1.3 3 3s-1.3 3-3 3h-6v-6z'/%3E%3C/g%3E%3C/svg%3E");
        }

        /* تنسيق استجابة المحتوى مع السايد بار */
        @media (min-width: 1024px) {
            .main-content {
                margin-right: 18rem;
            }
        }

        .card-hover {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .card-hover:hover {
            transform: translateY(-12px) scale(1.02);
            box-shadow: 0 25px 50px -12px rgba(234, 88, 12, 0.15);
        }

        .header-curve {
            position: relative;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(5px);
        }

        /* حل مشكلة التداخل في الهاتف */
        @media (max-width: 1023px) {
            .header-container {
                padding-right: 4.5rem !important; /* مساحة لزر القائمة */
            }
        }
    </style>
       <link rel="icon" type="image/png" href="logo.png">
</head>

<body class="min-h-screen">

    <?php include 'sidebar.php'; ?>

    <main class="main-content transition-all duration-300">
        
        <div class="fixed top-20 left-[-100px] w-64 h-64 bg-orange-100 rounded-full opacity-50 blur-3xl z-0 pointer-events-none"></div>

        <div class="header-curve shadow-sm border-b sticky top-0 z-[50]">
            <div class="container mx-auto px-6 py-5 flex justify-between items-center header-container">
                <div class="flex items-center gap-3">
                    <div class="p-2.5 bg-orange-500 rounded-2xl text-white shadow-lg shadow-orange-100">
                        
                    </div>
                    <div>
                        <h1 class="text-xl md:text-3xl font-black text-gray-900 leading-none">لوحة التحكم</h1>
                        <p class="text-xs md:text-sm text-gray-500 mt-1 font-bold">تصنيفات المنيو الرئيسي</p>
                    </div>
                </div>
                
                <a href="add_type.php" class="inline-flex items-center px-4 py-2.5 md:px-6 md:py-3 bg-gradient-to-r from-orange-500 to-red-600 text-white text-sm md:text-base font-bold rounded-2xl shadow-lg hover:shadow-orange-200 hover:scale-105 transition-all active:scale-95">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 ml-1 md:ml-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                    </svg>
                    <span class="hidden xs:inline">إضافة تصنيف</span>
                    <span class="xs:hidden">إضافة</span>
                </a>
            </div>
        </div>

        <div class="container mx-auto px-6 mt-12 relative z-10 pb-20">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">

                <?php 
                $delay = 0; 
                if($types->num_rows > 0) {
                    while($row = $types->fetch_assoc()){ 
                        $delay += 100;
                ?>
                    <div class="bg-white rounded-[2.5rem] shadow-xl shadow-gray-100/70 overflow-hidden card-hover animate__animated animate__fadeInUp border border-gray-100 group" style="animation-delay: <?php echo $delay; ?>ms;">
                        <div class="relative overflow-hidden aspect-[4/3]">
                            <img src="uploads/<?php echo $row['image']; ?>" 
                                 class="w-full h-full object-cover transition-transform duration-700 ease-out group-hover:scale-110"
                                 alt="<?php echo $row['name']; ?>">
                            <div class="absolute inset-x-0 bottom-0 h-2/3 bg-gradient-to-t from-black/80 via-black/20 to-transparent"></div>
                            <h2 class="absolute bottom-5 right-6 text-2xl font-black text-white tracking-tight">
                                <?php echo $row['name']; ?>
                            </h2>
                        </div>

                        <div class="p-6 bg-white">
                            <div class="flex items-center justify-center gap-3">
                                <a href="items.php?type_id=<?php echo $row['id']; ?>" 
                                   class="flex-1 text-center bg-slate-50 hover:bg-orange-500 hover:text-white text-slate-700 font-black py-3.5 rounded-2xl transition-all duration-300 text-sm shadow-sm">
                                    استعراض الأطباق
                                </a>

                                <button onclick="deleteType(<?php echo $row['id']; ?>)" 
                                        class="p-3.5 bg-slate-50 hover:bg-red-50 text-slate-400 hover:text-red-500 rounded-2xl transition-all duration-300 border border-transparent hover:border-red-100">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                <?php 
                    }
                } else {
                    echo '<div class="col-span-full text-center py-20 bg-white rounded-[3rem] shadow-inner border-2 border-dashed border-slate-100">
                            <p class="text-slate-400 font-bold text-xl">لا توجد تصنيفات حالياً.. ابدأ بإضافة أول تصنيف!</p>
                          </div>';
                }
                ?>

            </div>
        </div>
    </main>

    <script>
    function deleteType(id) {
        Swal.fire({
            title: 'هل أنت متأكد؟',
            text: "سيتم حذف التصنيف وجميع الأطباق التابعة له نهائياً!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#ef4444',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'نعم، احذف',
            cancelButtonText: 'إلغاء',
            reverseButtons: true,
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl px-6 py-3 font-bold',
                cancelButton: 'rounded-xl px-6 py-3 font-bold'
            }
        }).then((result) => {
            if (result.isConfirmed) {
                window.location.href = "types.php?delete=" + id;
            }
        })
    }
    </script>
</body>
</html>