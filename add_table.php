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

$success = false;
$error = false;

if(isset($_POST['add_table'])){
    $table_number = $_POST['table_number'];

    $stmt = $conn->prepare("INSERT INTO restaurant_tables (table_number) VALUES (?)");
    $stmt->bind_param("s", $table_number);

    if($stmt->execute()){
        $success = true;
    } else {
        $error = true;
    }
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إضافة طاولة جديدة | أمين POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');
        body { 
            font-family: 'Cairo', sans-serif;
            background-color: #fdfdfc;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='80' height='80' viewBox='0 0 80 80'%3E%3Cg fill='%230a0800' fill-opacity='0.03'%3E%3Cpath fill-rule='evenodd' d='M11 0c3 0 5.6 1.6 7 4.1C19.4 1.6 22 0 25 0h8v8c0 3-1.6 5.6-4.1 7 2.5 1.4 4.1 4 4.1 7v8h-8c-3 0-5.6-1.6-7-4.1C15.6 28.4 13 30 10 30H2v-8c0-3 1.6-5.6 4.1-7C3.6 13.6 2 11 2 8V0h9zm1 2v6c0 1.7-1.3 3-3 3s-3-1.3-3-3V2h6zm18 0v6c0 1.7-1.3 3-3 3s-3-1.3-3-3V2h6zM2 12h6c1.7 0 3 1.3 3 3s-1.3 3-3 3H2v-6zm18 0h6c1.7 0 3 1.3 3 3s-1.3 3-3 3h-6v-6zm20 6h6c1.7 0 3 1.3 3 3s-1.3 3-3 3h-6v-6zM2 20h6c1.7 0 3 1.3 3 3s-1.3 3-3 3H2v-6zm18 0h6c1.7 0 3 1.3 3 3s-1.3 3-3 3h-6v-6zM2 28h6c1.7 0 3 1.3 3 3s-1.3 3-3 3H2v-6zm18 0h6c1.7 0 3 1.3 3 3s-1.3 3-3 3h-6v-6z'/%3E%3C/g%3E%3C/svg%3E");
        }

        @media (min-width: 1024px) {
            .main-content { margin-right: 18rem; }
        }

        .form-card {
            backdrop-filter: blur(12px);
            background-color: rgba(255, 255, 255, 0.92);
        }
    </style>
       <link rel="icon" type="image/png" href="logo.png">
</head>

<body class="min-h-screen">

    <?php include 'sidebar.php'; ?>

    <main class="main-content transition-all duration-300 min-h-screen flex flex-col">
        
        <div class="p-6">
          
        </div>

        <div class="flex-grow flex items-center justify-center p-6 pt-0">
            <div class="form-card p-10 rounded-[3rem] shadow-2xl w-full max-w-md animate__animated animate__backInUp border border-white mb-10">
                
                <div class="text-center mb-10">
                    <div class="inline-flex p-5 bg-gradient-to-br from-green-400 to-blue-500 rounded-3xl mb-5 shadow-lg shadow-green-100">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-10 w-10 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                    </div>
                    <h2 class="text-3xl font-black text-gray-800 tracking-tight">إضافة طاولة</h2>
                    <p class="text-gray-400 mt-2 font-medium text-sm">أدخل رقم الطاولة لتعريفها في النظام</p>
                </div>

                <form method="POST" class="space-y-6">

                    <div class="space-y-2 text-right">
                        <label class="block text-sm font-bold text-gray-700 mr-2 tracking-wide">رقم الطاولة</label>
                        <input type="text" name="table_number" placeholder="مثلاً: الطاولة 1" required 
                        class="w-full bg-gray-50/50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-green-500 p-4 rounded-2xl transition-all outline-none text-gray-700 font-bold text-center text-xl tracking-widest">
                    </div>

                    <button name="add_table" class="w-full bg-gradient-to-r from-green-500 to-teal-600 text-white p-5 rounded-[1.5rem] font-black text-lg shadow-xl shadow-green-100 hover:shadow-green-300 transition-all transform hover:scale-[1.02] active:scale-95">
                        تأكيد الإضافة
                    </button>

                </form>
            </div>
        </div>
    </main>

    <?php if($success){ ?>
    <script>
        Swal.fire({
            icon: 'success',
            title: 'تمت الإضافة!',
            text: 'تم تسجيل رقم الطاولة بنجاح',
            confirmButtonColor: '#10b981',
            confirmButtonText: 'حسناً',
            customClass: {
                popup: 'rounded-[2rem]',
                confirmButton: 'rounded-xl font-bold px-8'
            }
        }).then(() => { window.location.href = "tables_list.php"; });
    </script>
    <?php } ?>

    <?php if($error){ ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'خطأ',
            text: 'حدث خطأ أثناء الإضافة، تأكد من صحة البيانات',
            confirmButtonColor: '#ef4444',
            customClass: {
                popup: 'rounded-[2rem]'
            }
        });
    </script>
    <?php } ?>

</body>
</html>