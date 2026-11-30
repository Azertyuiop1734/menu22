<?php
include 'db.php';
$conn->set_charset("utf8mb4");

// 1. معالجة حذف سجل من الأرشيف
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM order_archive WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: order_archive.php?status=deleted");
        exit();
    }
}

// 2. جلب الطلبيات المؤرشفة (الأحدث أولاً)
$orders = $conn->query("SELECT * FROM order_archive ORDER BY archived_at DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>أرشيف الطلبيات - POS SYSTEM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Cairo', sans-serif; background: #f8fafc; }
        
        /* تنسيق الجدول للهاتف */
        @media (max-width: 768px) {
            .responsive-table thead { display: none; }
            .responsive-table tbody { display: flex; flex-direction: column; gap: 1rem; padding: 1rem; }
            .responsive-table tr { 
                display: block; background: white; border-radius: 2rem; padding: 1.5rem; 
                box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1); border: 1px solid #f1f5f9;
            }
            .responsive-table td { 
                display: flex; justify-content: space-between; align-items: center;
                padding: 0.75rem 0; border-bottom: 1px dashed #f1f5f9;
            }
            .responsive-table td:last-child { border-bottom: none; justify-content: center; pt-4; }
            .responsive-table td::before { content: attr(data-label); font-weight: 900; color: #64748b; font-size: 0.8rem; }
        }

        .main-content { transition: margin 0.3s ease; }
        @media (min-width: 1024px) { .main-content { margin-right: 18rem; } }
    </style>
       <link rel="icon" type="image/png" href="logo.png">
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <main class="main-content p-4 md:p-8 lg:p-12">
        <div class="max-w-7xl mx-auto">
            
            <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4 bg-white p-6 rounded-[2.5rem] shadow-sm">
                <div>
                    <h1 class="text-2xl md:text-3xl font-black text-slate-800 flex items-center gap-3">
                        <span class="bg-orange-100 p-2 rounded-xl">🗄️</span> أرشيف الطلبيات
                    </h1>
                    <p class="text-slate-400 font-bold text-sm mt-1">عرض وإدارة جميع الطلبيات السابقة</p>
                </div>
                
                <div class="relative w-full md:w-80">
                    <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="ابحث عن طاولة أو صنف..." 
                           class="w-full pr-12 pl-4 py-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-orange-500 transition-all">
                    <i class="fa-solid fa-magnifying-glass absolute top-1/2 right-5 -translate-y-1/2 text-slate-400"></i>
                </div>
            </header>

            <div class="bg-white rounded-[2.5rem] shadow-xl border border-white overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-right responsive-table" id="archiveTable">
                        <thead class="bg-slate-50 text-slate-500 text-xs font-black uppercase tracking-widest">
                            <tr>
                                <th class="p-6">الصنف</th>
                                <th class="p-6">النوع</th>
                                <th class="p-6">الطاولة</th>
                                <th class="p-6">الكمية</th>
                                <th class="p-6">الإجمالي</th>
                                <th class="p-6">وقت الأرشفة</th>
                                <th class="p-6 text-center">إجراءات</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            <?php if($orders->num_rows > 0): ?>
                                <?php while($row = $orders->fetch_assoc()): ?>
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td data-label="الصنف" class="p-6 font-black text-slate-700">
                                        <?php echo $row['item_name']; ?>
                                    </td>
                                    <td data-label="النوع" class="p-6">
                                        <span class="bg-slate-100 text-slate-600 px-3 py-1 rounded-lg text-xs font-bold">
                                            <?php echo $row['type_name']; ?>
                                        </span>
                                    </td>
                                    <td data-label="الطاولة" class="p-6">
                                        <span class="bg-orange-50 text-orange-600 px-3 py-1 rounded-lg text-xs font-black">
                                            الطاولة #<?php echo $row['table_id']; ?>
                                        </span>
                                    </td>
                                    <td data-label="الكمية" class="p-6 font-bold text-slate-600">
                                        <?php echo $row['quantity']; ?>x
                                    </td>
                                    <td data-label="الإجمالي" class="p-6 font-black text-green-600">
                                        <?php echo number_format($row['price'] * $row['quantity'], 2); ?> د.ج
                                    </td>
                                    <td data-label="تاريخ الأرشفة" class="p-6 text-xs text-slate-400 font-bold">
                                        <?php echo date('Y/m/d H:i', strtotime($row['archived_at'])); ?>
                                    </td>
                                    <td data-label="إجراءات" class="p-6 text-center">
                                        <button onclick="confirmDelete(<?php echo $row['id']; ?>)" 
                                                class="text-red-400 hover:text-red-600 bg-red-50 hover:bg-red-100 w-10 h-10 rounded-xl transition-all">
                                            <i class="fa-solid fa-trash-can"></i>
                                        </button>
                                    </td>
                                </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="7" class="p-20 text-center text-slate-400 font-bold">
                                        <div class="text-5xl mb-4">📂</div>
                                        الأرشيف فارغ حالياً
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <script>
        // البحث السريع
        function searchTable() {
            let input = document.getElementById("searchInput");
            let filter = input.value.toLowerCase();
            let table = document.getElementById("archiveTable");
            let tr = table.getElementsByTagName("tr");

            for (let i = 1; i < tr.length; i++) {
                let text = tr[i].textContent.toLowerCase();
                tr[i].style.display = text.includes(filter) ? "" : "none";
            }
        }

        // تأكيد الحذف
        function confirmDelete(id) {
            Swal.fire({
                title: 'هل أنت متأكد؟',
                text: "سيتم حذف هذا السجل نهائياً من الأرشيف!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#64748b',
                confirmButtonText: 'نعم، احذف',
                cancelButtonText: 'إلغاء',
                borderRadius: '2rem'
            }).then((result) => {
                if (result.isConfirmed) {
                    window.location.href = `order_archive.php?delete_id=${id}`;
                }
            })
        }

        // تنبيه النجاح
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.has('status') && urlParams.get('status') === 'deleted') {
            Swal.fire({
                title: 'تم الحذف!',
                icon: 'success',
                timer: 2000,
                showConfirmButton: false,
                borderRadius: '2rem'
            });
        }
    </script>
</body>
</html>