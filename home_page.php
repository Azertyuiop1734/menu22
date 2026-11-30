<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'db.php';
$res = $conn->query("SELECT COUNT(*) as total FROM orders");
$data = $res->fetch_assoc();
$initial_count = $data['total'];
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
    <link rel="icon" type="image/png" href="logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>شاشة إدارة المطبخ الاحترافية</title>

    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;800;900&display=swap');

        body {
            font-family: 'Cairo', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            margin: 0;
        }

        .bg-pattern {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -1;
            opacity: 0.05;
            background-image: url('https://www.transparenttextures.com/patterns/food.png');
        }

        /* تنسيق استجابة المحتوى مع السايد بار */
        @media (min-width: 1024px) {
            .main-content {
                margin-right: 18rem;
                /* إزاحة المحتوى لليسار لترك مساحة للسايد بار */
            }
        }

        @media print {

            /* إخفاء كل محتويات الصفحة تماماً */
            body * {
                display: none !important;
            }

            /* إظهار الحاوية المخصصة للطباعة فقط */
            #print-section,
            #print-section * {
                display: block !important;
                visibility: visible !important;
            }

            #print-section {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                direction: rtl;
                font-family: 'Cairo', sans-serif;
            }
        }

        /* إخفاء حاوية الطباعة في العرض العادي */
        #print-section {
            display: none;
        }
    </style>
    <style>
        /* ... التنسيقات السابقة ... */

        /* تصغير البطاقات في العرض العادي */
        #orders-display {
            display: grid;
            /* جعل الحد الأدنى للبطاقة 220px بدلاً من 280px */
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 1rem;
        }

        @media print {
            body * {
                display: none !important;
            }

            #print-section,
            #print-section * {
                display: block !important;
                visibility: visible !important;
            }

            #print-section {
                position: absolute;
                left: 0;
                top: 0;
                width: 80mm;
                /* عرض الطابعة الحرارية القياسي */
                font-family: 'Cairo', sans-serif;
                padding: 2mm;
                background: white;
            }

            /* إلغاء الحواف والظلال عند الطباعة لجعلها تبدو كفاتورة رسمية */
            .print-target {
                border: none !important;
                box-shadow: none !important;
                width: 100%;
            }

            /* تصغير الصور أو إخفاؤها في الفاتورة لتوفير الورق */
            .no-print-thermal {
                display: none !important;
            }

            @page {
                size: 80mm auto;
                /* جعل الطول تلقائي حسب المحتوى */
                margin: 0;
            }
        }
    </style>
</head>

<body class="antialiased">
    <div id="print-section"></div>
    <div class="bg-pattern"></div>

    <?php include 'sidebar.php'; ?>

    <main class="main-content min-h-screen transition-all duration-300">

        <div id="start-overlay" class="fixed inset-0 z-[2000] flex items-center justify-center p-4">
            <div class="bg-white rounded-[2.5rem] p-12 text-center shadow-2xl max-w-md w-full animate__animated animate__zoomIn">
                <div class="text-8xl mb-6">👨‍🍳</div>
                <h1 class="text-3xl font-black text-slate-800 mb-2">جاهز للطبخ؟</h1>
                <p class="text-slate-500 mb-8">قم بتفعيل النظام لبدء استقبال الطلبات المباشرة.</p>
                <button onclick="activateLiveSystem()" class="w-full bg-orange-500 hover:bg-orange-600 text-white px-8 py-5 rounded-2xl font-black text-xl shadow-lg transition-all active:scale-95">
                    تشغيل المطبخ الآن
                </button>
            </div>
        </div>

        <audio id="myNotificationSound" preload="auto">
            <source src="preview.mp3" type="audio/mpeg">
        </audio>

        <div class="p-4 md:p-8 max-w-7xl mx-auto">
            <header class="flex flex-col md:flex-row justify-between items-center mb-10 bg-white/80 backdrop-blur-md p-6 rounded-[2rem] shadow-xl border border-white">
                <div class="flex items-center gap-4 mb-4 md:mb-0">
                    <div class="bg-orange-100 p-3 rounded-2xl">
                        <span class="text-3xl">🔥</span>
                    </div>
                    <div>
                        <h1 class="text-3xl font-black text-slate-800">طلبات المطبخ</h1>
                        <p id="status-text" class="text-slate-500 font-bold">بانتظار التفعيل...</p>
                    </div>
                </div>

                <div id="live-indicator" class="flex items-center gap-3 bg-white px-5 py-3 rounded-2xl shadow-inner border border-slate-100">
                    <span class="relative flex h-3 w-3">
                        <span class="animate-ping absolute inline-flex h-full w-full rounded-full bg-green-400 opacity-75"></span>
                        <span class="relative inline-flex rounded-full h-3 w-3 bg-green-500"></span>
                    </span>
                    <span class="font-black text-slate-700 text-sm">بث مباشر</span>
                </div>
            </header>

            <div id="orders-display">
                <div class="col-span-full text-center py-20">
                    <div class="animate-spin inline-block w-12 h-12 border-[6px] border-orange-500 border-t-transparent rounded-full"></div>
                    <p class="mt-4 font-bold text-slate-400">في انتظار بدء النظام...</p>
                </div>
            </div>
        </div>
    </main>

    <script>
        let lastCount = <?php echo $initial_count; ?>;

        function activateLiveSystem() {
            let sound = document.getElementById('myNotificationSound');
            sound.play().then(() => {
                sound.pause();
                sound.currentTime = 0;
                document.getElementById('start-overlay').classList.add('animate__animated', 'animate__fadeOutUp');
                setTimeout(() => {
                    document.getElementById('start-overlay').style.display = 'none';
                    $("#orders-display").load("fetch_orders.php");
                }, 500);

                document.getElementById('status-text').innerText = "نظام المطبخ متصل ونشط";
                setInterval(checkNewOrders, 3000);
            }).catch(e => {
                console.log("Audio block:", e);
                // إخفاء الشاشة حتى لو فشل الصوت (للتجربة)
                document.getElementById('start-overlay').style.display = 'none';
            });
        }

        function checkNewOrders() {
            $.get('check_orders_count.php', function(data) {
                let currentCount = parseInt($.trim(data));
                if (currentCount > lastCount) {
                    document.getElementById('myNotificationSound').play();
                    $("#orders-display").load("fetch_orders.php");
                    lastCount = currentCount;
                }
            });
        }

        function completeOrder(orderId) {
            const card = document.getElementById('order-' + orderId);
            const printContent = card.querySelector('.print-target').innerHTML; // نأخذ نسخة من المحتوى
            const printSection = document.getElementById('print-section');

            // 1. تمييز الكرت بصرياً
            card.classList.add('ring-4', 'ring-green-500', 'animate__animated', 'animate__pulse');

            // 2. وضع المحتوى في حاوية الطباعة المخصصة
            printSection.innerHTML = printContent;

            // 3. أمر الطباعة مع تأخير بسيط لضمان تحميل المحتوى في DOM
            setTimeout(() => {
                window.print();

                // 4. تنظيف حاوية الطباعة بعد الانتهاء
                printSection.innerHTML = "";

                // 5. حركة الخروج وحذف الطلب من قاعدة البيانات
                card.classList.replace('animate__pulse', 'animate__zoomOutRight');

                setTimeout(() => {
                    $.post('complete_order.php', {
                        id: orderId
                    }, function(response) {
                        if (response.trim() === "success") {
                            card.remove();
                            // تحديث العداد
                            if (typeof lastCount !== 'undefined') lastCount--;
                        }
                    });
                }, 600);
            }, 300);
        }
        // دالة الإتمام بدون طباعة
        // 1. إتمام بدون طباعة
        function finishWithoutPrint(orderId) {
            const card = document.getElementById('order-' + orderId);
            card.style.opacity = '0.5'; // تعتيم الكارت أثناء المعالجة

            $.post('complete_order.php', {
                id: orderId
            }, function(response) {
                if (response.trim() === "success") {
                    card.classList.add('animate__animated', 'animate__fadeOutDown');
                    setTimeout(() => {
                        card.remove();
                        if (typeof lastCount !== 'undefined') lastCount--;
                    }, 500);
                }
            });
        }

        // 2. وظيفة إلغاء الطلب مع SweetAlert
function cancelOrder(orderId) {
    Swal.fire({
        title: 'هل أنت متأكد؟',
        text: "سيتم حذف هذا الطلب نهائياً ولن يظهر في الأرشيف!",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#ef4444', // لون أحمر
        cancelButtonColor: '#94a3b8',
        confirmButtonText: 'نعم، احذف الطلب',
        cancelButtonText: 'إلغاء',
        reverseButtons: true
    }).then((result) => {
        if (result.isConfirmed) {
            const card = document.getElementById('order-' + orderId);
            
            $.post('complete_order.php', { id: orderId, action: 'cancel' }, function(response) {
                if(response.trim() === "success") {
                    card.classList.add('animate__animated', 'animate__zoomOutLeft');
                    setTimeout(() => {
                        card.remove();
                        if (typeof lastCount !== 'undefined') lastCount--;
                    }, 500);

                    Swal.fire(
                        'تم الحذف!',
                        'تم إلغاء الطلب بنجاح.',
                        'success'
                    );
                } else {
                    Swal.fire('خطأ!', 'حدثت مشكلة أثناء الحذف.', 'error');
                }
            });
        }
    });
}
    </script>
</body>

</html>