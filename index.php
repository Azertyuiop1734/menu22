<?php
session_start();

$error = false;

if (isset($_POST['login'])) {
    $password = $_POST['password'];

    // التحقق من كلمة السر المطلوبة
    if ($password === "lot39") {
        $_SESSION['admin_logged_in'] = true;
        header("Location: home_page.php"); // التوجيه إلى الصفحة الرئيسية
        exit();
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
    <title>تسجيل الدخول |  POS</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css"/>
    <link rel="icon" type="image/png" href="logo.png">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;900&display=swap');
        body { 
            font-family: 'Cairo', sans-serif;
            background: #f8fafc;
        }
        .glass-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        .bg-pattern {
            background-color: #f8fafc;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='100' height='100' viewBox='0 0 100 100'%3E%3Cg fill-opacity='0.02' fill='%23f97316'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3z'/%3E%3C/g%3E%3C/svg%3E");
        }
    </style>
</head>
<body class="bg-pattern min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md animate__animated animate__fadeIn">
        
        <div class="text-center mb-8">
            <div class="inline-flex p-4 bg-white rounded-[2rem] shadow-xl mb-4 animate__animated animate__bounceIn">
                <span class="text-4xl">👨‍🍳</span>
            </div>
            <h1 class="text-3xl font-black text-slate-800">تسجيل الدخول الى نضام   <span class="text-orange-500">المطعم</span></h1>
            <p class="text-slate-400 font-bold text-sm mt-1 uppercase tracking-widest">نظام إدارة المطبخ المتكامل</p>
        </div>

        <div class="glass-card p-10 rounded-[3rem] shadow-2xl shadow-orange-100/50 border border-white relative overflow-hidden">
            
            <div class="relative z-10">
                <h2 class="text-2xl font-bold text-slate-800 mb-2">مرحباً بك مجدداً</h2>
                <p class="text-slate-500 text-sm mb-8 font-medium">الرجاء إدخال كلمة السر للوصول إلى لوحة التحكم</p>

                <form method="POST" class="space-y-6">
                    <div>
                        <label class="block text-sm font-black text-slate-700 mb-2 mr-1">كلمة المرور</label>
                        <input type="password" name="password" required placeholder="••••••••"
                            class="w-full px-6 py-4 bg-slate-50 border-2 border-slate-100 rounded-2xl focus:border-orange-500 focus:bg-white outline-none transition-all text-center text-2xl tracking-[0.5em] font-bold text-slate-800 shadow-inner">
                    </div>

                    <?php if ($error): ?>
                        <div class="bg-red-50 text-red-500 text-xs font-bold p-4 rounded-xl flex items-center gap-2 animate__animated animate__shakeX">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd" />
                            </svg>
                            كلمة المرور غير صحيحة، حاول مجدداً
                        </div>
                    <?php endif; ?>

                    <button name="login" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-black py-4 rounded-2xl shadow-lg shadow-orange-200 transition-all transform hover:scale-[1.02] active:scale-95 flex items-center justify-center gap-2">
                        <span>دخول للنظام</span>
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M11 16l-4-4m0 0l4-4m-4 4h14" />
                        </svg>
                    </button>
                </form>
            </div>

            <div class="absolute -bottom-10 -left-10 w-32 h-32 bg-orange-50 rounded-full opacity-50"></div>
        </div>

        <p class="text-center mt-8 text-slate-400 text-xs font-medium">
            &copy; 2024 جميع الحقوق محفوظة لـ <span class="text-slate-600 font-bold">أمين POS</span>
        </p>
    </div>

</body>
</html>