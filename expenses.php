<?php
include 'db.php';
$conn->set_charset("utf8mb4");

// 1. معالجة حذف مصروف
if (isset($_GET['delete_id'])) {
    $id = intval($_GET['delete_id']);
    $stmt = $conn->prepare("DELETE FROM expenses WHERE id = ?");
    $stmt->bind_param("i", $id);
    if ($stmt->execute()) {
        header("Location: expenses.php?status=deleted");
        exit();
    }
}

// 2. معالجة إضافة مصروف جديد
$message = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add_expense'])) {
    $name = $_POST['name'];
    $details = $_POST['details'];
    $price = $_POST['price'];
    $date = $_POST['expense_date'];

    $stmt = $conn->prepare("INSERT INTO expenses (name, details, price, expense_date) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("ssds", $name, $details, $price, $date);

    if ($stmt->execute()) {
        $message = "success";
    } else {
        $message = "error";
    }
}

// 3. جلب المصاريف
$expenses = $conn->query("SELECT * FROM expenses ORDER BY expense_date DESC, id DESC");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
       <link rel="icon" type="image/png" href="logo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة المصاريف - POS SYSTEM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        body { font-family: 'Cairo', sans-serif; background: #f8fafc; }
        
        @media (min-width: 1024px) {
            .main-content { margin-right: 18rem; }
        }

        /* تنسيق الهاتف - نظام البطاقات النظيف */
        @media (max-width: 768px) {
            .responsive-table thead { display: none; } /* إخفاء الهيدر تماماً في الهاتف */
            
            .responsive-table tbody {
                display: flex;
                flex-direction: column;
                gap: 1rem;
                padding: 0.5rem;
            }

            .responsive-table tr { 
                display: block; 
                background: white; 
                border-radius: 1.5rem; 
                padding: 1.25rem; 
                box-shadow: 0 4px 15px -3px rgba(0,0,0,0.07);
                border: 1px solid #f1f5f9;
                position: relative;
            }

            .responsive-table td { 
                display: flex; 
                padding: 0.5rem 0; 
                border-bottom: 1px solid #f8fafc;
                font-size: 0.95rem;
                flex-direction: column; /* جعل العنوان فوق القيمة لراحة العين */
            }

            .responsive-table td:last-child { 
                border-bottom: none; 
                margin-top: 0.5rem;
                flex-direction: row; /* زر الحذف يظل بجانب العنوان */
                justify-content: center;
            }

            .responsive-table td::before { 
                content: attr(data-label); 
                font-weight: 800; 
                color: #f97316; /* لون برتقالي للعناوين الجانبية */
                font-size: 0.75rem;
                margin-bottom: 0.25rem;
                display: block;
            }

            /* تمييز السعر في الهاتف */
            .price-badge {
                font-size: 1.25rem !important;
                color: #16a34a !important; /* لون أخضر للمال */
            }
        }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <main class="main-content p-4 md:p-8 lg:p-12 transition-all duration-300">
        <div class="max-w-6xl mx-auto">
            
            <header class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 bg-white p-5 rounded-[2rem] shadow-sm gap-4">
                <div>
                    <br><br>
                 
                    <h1 class="text-xl md:text-3xl font-black text-slate-800 border-r-4 border-orange-500 pr-3">إدارة المصاريف 💸</h1>
                </div>
                <div class="relative w-full md:w-64">
                    <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="ابحث هنا..." 
                           class="w-full pr-10 pl-4 py-3 bg-slate-50 border border-slate-200 rounded-2xl outline-none text-sm">
                    <i class="fa-solid fa-magnifying-glass absolute top-1/2 right-4 -translate-y-1/2 text-slate-400"></i>
                </div>
            </header>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <div class="bg-white p-6 rounded-[2.5rem] shadow-xl border border-white h-fit">
                    <h2 class="text-lg font-black mb-6 text-slate-700 flex items-center gap-2">
                        <i class="fa-solid fa-plus-circle text-orange-500"></i> إضافة مصروف
                    </h2>
                    <form method="POST" class="space-y-4">
                        <input type="text" name="name" required placeholder="اسم المصروف" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none focus:ring-2 focus:ring-orange-500">
                        <div class="grid grid-cols-2 gap-3">
                            <input type="number" step="0.01" name="price" required placeholder="السعر" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none">
                            <input type="date" name="expense_date" required value="<?php echo date('Y-m-d'); ?>" class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none text-xs">
                        </div>
                        <textarea name="details" rows="3" placeholder="التفاصيل..." class="w-full p-4 bg-slate-50 border border-slate-200 rounded-2xl outline-none"></textarea>
                        <button type="submit" name="add_expense" class="w-full bg-orange-500 hover:bg-orange-600 text-white font-black py-4 rounded-2xl shadow-lg transition-all active:scale-95">
                            حفظ البيانات
                        </button>
                    </form>
                </div>

                <div class="lg:col-span-2">
                    <div class="bg-white rounded-[2.5rem] shadow-xl border border-white overflow-hidden">
                        <div class="p-5 bg-slate-50/50 border-b border-slate-100 flex justify-between items-center">
                            <h2 class="font-black text-slate-700">السجلات الحالية</h2>
                            <span class="text-xs font-bold text-orange-500 bg-orange-50 px-3 py-1 rounded-full"><?php echo $expenses->num_rows; ?> عملية</span>
                        </div>
                        
                        <div class="overflow-hidden">
                            <table class="w-full text-right responsive-table" id="expensesTable">
                                <thead class="bg-slate-50 text-slate-400 text-xs font-black">
                                    <tr>
                                        <th class="p-4">المصروف</th>
                                        <th class="p-4">التاريخ</th>
                                        <th class="p-4">السعر</th>
                                        <th class="p-4">التفاصيل</th>
                                        <th class="p-4 text-center">حذف</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-slate-50">
                                    <?php while($row = $expenses->fetch_assoc()): ?>
                                    <tr class="hover:bg-slate-50 transition-colors">
                                        <td data-label="المصروف" class="p-4 font-bold text-slate-800 underline decoration-orange-200 decoration-2 underline-offset-4">
                                            <?php echo $row['name']; ?>
                                        </td>
                                        <td data-label="التاريخ" class="p-4 text-xs text-slate-500">
                                            <?php echo $row['expense_date']; ?>
                                        </td>
                                        <td data-label="السعر" class="p-4 font-black text-orange-600 price-badge">
                                            <?php echo number_format($row['price'], 2); ?> د.ج
                                        </td>
                                        <td data-label="التفاصيل" class="p-4 text-sm text-slate-600 leading-relaxed">
                                            <?php echo !empty($row['details']) ? nl2br(htmlspecialchars($row['details'])) : '<span class="text-slate-300 italic text-xs">لا يوجد</span>'; ?>
                                        </td>
                                        <td data-label="إجراءات" class="p-4 text-center">
                                            <button onclick="confirmDelete(<?php echo $row['id']; ?>)" 
                                                    class="bg-red-50 text-red-500 w-full md:w-auto px-4 py-2 rounded-xl hover:bg-red-500 hover:text-white transition-all">
                                                <i class="fa-solid fa-trash-can"></i> حذف
                                            </button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </main>

    <script>
        function searchTable() {
            let filter = document.getElementById("searchInput").value.toLowerCase();
            let rows = document.querySelectorAll("#expensesTable tbody tr");
            rows.forEach(row => {
                row.style.display = row.innerText.toLowerCase().includes(filter) ? "" : "none";
            });
        }

        function confirmDelete(id) {
            Swal.fire({
                title: 'هل تريد الحذف؟',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                confirmButtonText: 'نعم، حذف',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) window.location.href = `expenses.php?delete_id=${id}`;
            });
        }
    </script>
</body>
</html>