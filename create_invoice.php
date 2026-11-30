<!DOCTYPE html>
<html lang="ar" dir="rtl">

<head>
     <link rel="icon" type="image/png" href="logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إنشاء فاتورة جديدة</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css" />
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <style> 
    body { font-family: 'Cairo', sans-serif; } 

    /* تنسيق شاشة العرض العادية */
    #print-receipt {
        display: none; /* مخفي في الشاشة العادية */
        padding: 10px;
        direction: rtl;
    }

    @media print {
        /* 1. إخفاء العناصر غير المطلوبة في الطباعة بالاسم */
        aside, main, section, .swal2-container { 
            display: none !important; 
        }

        /* 2. التأكد من أن الـ body والـ html لديهم أبعاد صحيحة للطباعة */
        body, html {
            background: white !important;
            margin: 0 !important;
            padding: 0 !important;
            height: auto !important;
            overflow: visible !important;
        }

        /* 3. إظهار حاوية الطباعة فقط */
        #print-receipt { 
            display: block !important; 
            width: 80mm; /* عرض ورق الطابعة الحرارية */
            position: absolute;
            top: 0;
            left: 0;
            visibility: visible !important;
        }

        /* تحسينات لجدول الطباعة */
        .receipt-table th, .receipt-table td {
            padding: 5px 0;
        }
    }

    /* تنسيقات شكل الفاتورة (للعرض والطباعة) */
    .receipt-header { text-align: center; border-bottom: 1px dashed #000; padding-bottom: 10px; margin-bottom: 10px; }
    .receipt-table { width: 100%; border-collapse: collapse; font-size: 12px; }
    .receipt-table th { border-bottom: 1px solid #000; text-align: right; }
    .receipt-footer { border-top: 1px dashed #000; margin-top: 10px; padding-top: 10px; font-weight: bold; }
</style>
</head>

<body class="bg-slate-50 flex h-screen overflow-hidden">
    <div id="print-receipt">
        <div class="receipt-header">
            <h2 style="margin:0;">مطعمك المفضل 🍔</h2>
            <p style="font-size:10px;">فاتورة طلب خارجية</p>
            <div style="display:flex; justify-content:space-between; font-size:10px;">
                <span id="print-date"></span>
                <span id="print-table"></span>
            </div>
        </div>
        <table class="receipt-table">
            <thead>
                <tr>
                    <th>الصنف</th>
                    <th>كمية</th>
                    <th>سعر</th>
                </tr>
            </thead>
            <tbody id="print-items-body">
            </tbody>
        </table>
        <div class="receipt-footer">
            <div style="display:flex; justify-content:space-between;">
                <span>الإجمالي:</span>
                <span id="print-total"></span>
            </div>
            <p style="text-align:center; font-size:10px; margin-top:10px;">شكراً لزيارتكم!</p>
        </div>
    </div>
    <aside class="w-32 bg-white border-l flex flex-col items-center py-6 gap-4 overflow-y-auto">
        <h2 class="text-xs font-black text-slate-400 mb-2">الأصناف</h2>
        <?php
        include 'db.php';
        $types = $conn->query("SELECT * FROM types");
        while ($type = $types->fetch_assoc()):
        ?>
            <button onclick="loadItems(<?php echo $type['id']; ?>)"
                class="category-btn group flex flex-col items-center p-3 rounded-2xl hover:bg-orange-50 transition-all w-20 border border-transparent hover:border-orange-200">
                <img src="uploads/<?php echo $type['image']; ?>" class="w-10 h-10 object-cover rounded-full mb-2 group-hover:scale-110 transition-transform">
                <span class="text-[10px] font-bold text-slate-700 text-center"><?php echo $type['name']; ?></span>
            </button>
        <?php endwhile; ?>
    </aside>

    <main class="flex-grow p-6 overflow-y-auto">
       <header class="flex justify-between items-center mb-8">
    <div class="flex items-center gap-4">
        <button onclick="history.back()" 
                class="bg-white p-2 rounded-xl shadow-sm border border-slate-200 hover:bg-slate-50 transition-all text-slate-600 hover:text-orange-600 group">
            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-6 h-6">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
            </svg>
        </button>
        
        <h1 class="text-2xl font-black text-slate-800">قائمة الطعام</h1>
    </div>

   
</header>

        <div id="items-container" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            <div class="col-span-full text-center py-20 text-slate-400">
                <p>إختر صنفاً من اليمين لعرض المنتجات 🍕</p>
            </div>
        </div>
    </main>

    <section class="w-96 bg-white border-r shadow-2xl flex flex-col">
        <div class="p-6 border-b">
            <h2 class="text-xl font-black text-slate-800">الطلب الحالي</h2>
            <p class="text-xs text-slate-400">رقم الطاولة: <input type="number" id="table_id" value="1" class="w-10 border-none font-bold text-orange-500"></p>
        </div>

        <div id="cart-items" class="flex-grow overflow-y-auto p-4 space-y-4">
        </div>

        <div class="p-6 bg-slate-50 space-y-4">
            <div class="flex justify-between font-black text-xl">
                <span>الإجمالي:</span>
                <span id="grand-total" class="text-orange-600">0.00 د.ج</span>
            </div>
            <div class="grid grid-cols-2 gap-2 mt-4">
                <button onclick="handleAction(false)" class="bg-slate-800 text-white font-bold py-3 rounded-2xl text-xs uppercase transition-all active:scale-95">
                    حفظ فقط
                </button>
                <button onclick="handleAction(true)" class="bg-green-600 text-white font-bold py-3 rounded-2xl text-xs uppercase transition-all active:scale-95 flex items-center justify-center gap-2">
                    حفظ وطباعة <span class="text-lg">🖨️</span>
                </button>
            </div>
        </div>
    </section>

    <script>
        let cart = [];

        // 1. جلب المنتجات بناءً على النوع
        function loadItems(typeId) {
            $("#items-container").html('<div class="col-span-full text-center py-10"><div class="animate-spin inline-block w-8 h-8 border-4 border-orange-500 border-t-transparent rounded-full"></div></div>');
            $.get('get_items_by_type.php', {
                type_id: typeId
            }, function(data) {
                $("#items-container").html(data);
            });
        }

        // 2. إضافة منتج للسلة
        function addToCart(id, name, price, type_name, image) {
            let found = cart.find(item => item.id === id);
            if (found) {
                found.qty++;
            } else {
                cart.push({
                    id,
                    name,
                    price,
                    type_name,
                    image,
                    qty: 1
                });
            }
            updateCartUI();
        }

        // 3. تحديث واجهة السلة
        function updateCartUI() {
            let cartHTML = '';
            let total = 0;

            cart.forEach((item, index) => {
                let itemTotal = item.price * item.qty;
                total += itemTotal;
                cartHTML += `
                <div class="flex items-center gap-3 bg-white p-3 rounded-xl border border-slate-100 animate__animated animate__fadeInRight">
                    <img src="uploads/${item.image}" class="w-12 h-12 rounded-lg object-cover">
                    <div class="flex-grow">
                        <h4 class="text-sm font-bold text-slate-800">${item.name}</h4>
                        <p class="text-xs text-slate-400">${item.price} د.ج</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <button onclick="changeQty(${index}, -1)" class="w-6 h-6 rounded bg-slate-100 text-slate-600">-</button>
                        <span class="font-bold text-sm">${item.qty}</span>
                        <button onclick="changeQty(${index}, 1)" class="w-6 h-6 rounded bg-orange-100 text-orange-600">+</button>
                    </div>
                </div>`;
            });

            $("#cart-items").html(cartHTML);
            $("#grand-total").text(total.toFixed(2) + ' د.ج');
        }

        function changeQty(index, delta) {
            cart[index].qty += delta;
            if (cart[index].qty <= 0) cart.splice(index, 1);
            updateCartUI();
        }

        // 1. وظيفة حفظ الفاتورة (أصبحت ترجع Promise لضمان نجاح الحفظ قبل الطباعة)
        function saveInvoice() {
            return new Promise((resolve, reject) => {
                if (cart.length === 0) {
                    Swal.fire('تنبيه', 'السلة فارغة!', 'warning');
                    reject("empty cart");
                    return;
                }

                $.post('save_to_archive.php', {
                    cart: JSON.stringify(cart),
                    table_id: $("#table_id").val()
                }, function(res) {
                    if (res.trim() === 'success') {
                        Swal.fire({
                            icon: 'success',
                            title: 'تم الحفظ بنجاح',
                            showConfirmButton: false,
                            timer: 1500
                        });
                        resolve("success"); // إرجاع وعد بالنجاح
                    } else {
                        Swal.fire('خطأ', 'تعذر حفظ البيانات', 'error');
                        reject("save error");
                    }
                });
            });
        }

        // 2. وظيفة الطباعة (تستلم السلة والبيانات كمعاملات لملء الفاتورة الحرارية)
        function printReceipt(tableId, total) {
            // 1. ملء بيانات الطباعة
            const now = new Date();
            $("#print-date").text(now.toLocaleString('ar-DZ'));
            $("#print-table").text("طاولة: " + tableId);

            let rows = '';
            cart.forEach(item => {
                rows += `
            <tr>
                <td>${item.name}</td>
                <td style="text-align:center;">${item.qty}</td>
                <td style="text-align:left;">${(item.price * item.qty).toFixed(2)}</td>
            </tr>
        `;
            });

            $("#print-items-body").html(rows);
            $("#print-total").text(total.toFixed(2) + " د.ج");

            // 2. أمر الطباعة مع تأخير بسيط (هذا هو المفتاح!)
            setTimeout(() => {
                window.print();
                cart = []; // تصفير السلة بعد الطباعة
                updateCartUI();
            }, 300); // تأخير 300 مللي ثانية (ثلث ثانية)
        }

        // 3. وظيفة المعالج للأزرار (الدالة التي يتم استدعاؤها عند الضغط على الأزرار)
        function handleAction(shouldPrint) {
            let tableId = $("#table_id").val();
            let totalText = $("#grand-total").text().split(' ')[0]; // استخراج الرقم من "200.00 د.ج"
            let grandTotal = parseFloat(totalText);

            // دمج الحفظ والطباعة باستخدام Promises
            saveInvoice().then(() => {
                // إذا نجح الحفظ وكان مطلوب الطباعة، نقوم بها
                if (shouldPrint) {
                    printReceipt(tableId, grandTotal);
                } else {
                    // إذا لم يكن مطلوباً، نكتفي بالتصفير
                    cart = [];
                    updateCartUI();
                }
            }).catch((e) => {
                console.error("لم يتم حفظ الفاتورة:", e);
            });
        }
    </script>
</body>

</html>