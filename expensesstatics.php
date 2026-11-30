<?php
include 'db.php';
$conn->set_charset("utf8mb4");

// 1. جلب إجمالي المبيعات من أرشيف الطلبيات (فقط التي تم تسليمها)
$sales_query = $conn->query("SELECT SUM(price * quantity) as total_sales FROM order_archive WHERE order_status = 'delivered'");
$total_sales = $sales_query->fetch_assoc()['total_sales'] ?? 0;

// 2. جلب إجمالي المصاريف من جدول المصاريف
$expenses_query = $conn->query("SELECT SUM(price) as total_expenses FROM expenses");
$total_expenses = $expenses_query->fetch_assoc()['total_expenses'] ?? 0;

// 3. حساب صافي الربح
$total_profit = $total_sales - $total_expenses;

// 4. تحضير بيانات المنحنى البياني لآخر 6 أشهر
$months_labels = [];
$monthly_profits = [];

for ($i = 5; $i >= 0; $i--) {
    $target_month = date('Y-m', strtotime("-$i months"));
    $display_name = date('M', strtotime("-$i months")); // اسم الشهر بالعربي أو الإنجليزي
    
    // مبيعات الشهر المحدد
    $s_res = $conn->query("SELECT SUM(price * quantity) as m_sales FROM order_archive WHERE order_status = 'delivered' AND DATE_FORMAT(order_date, '%Y-%m') = '$target_month'")->fetch_assoc();
    $m_sales = $s_res['m_sales'] ?? 0;
    
    // مصاريف الشهر المحدد
    $e_res = $conn->query("SELECT SUM(price) as m_expenses FROM expenses WHERE DATE_FORMAT(expense_date, '%Y-%m') = '$target_month'")->fetch_assoc();
    $m_expenses = $e_res['m_expenses'] ?? 0;
    
    $months_labels[] = $display_name;
    $monthly_profits[] = $m_sales - $m_expenses;
}
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
       <link rel="icon" type="image/png" href="logo.png">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>الإحصائيات المالية - POS SYSTEM</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;700;900&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Cairo', sans-serif; background: #f8fafc; }
        .stat-card { transition: all 0.3s ease; }
        .stat-card:hover { transform: translateY(-5px); }
    </style>
</head>
<body>

    <?php include 'sidebar.php'; ?>

    <main class="main-content p-4 md:p-8 lg:p-12 transition-all">
        <div class="max-w-6xl mx-auto">
            
            <header class="mb-10 flex justify-between items-end">
                <div>
                    <h1 class="text-3xl font-black text-slate-800">لوحة الإحصائيات 📊</h1>
                    <p class="text-slate-400 font-bold mt-2">تحليل المبيعات، المصاريف، وصافي الأرباح</p>
                </div>
                <div class="hidden md:block text-left">
                    <span class="text-xs font-black text-slate-400 block uppercase">تاريخ اليوم</span>
                    <span class="text-sm font-bold text-slate-700"><?php echo date('Y-m-d'); ?></span>
                </div>
            </header>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-10">
                
                <div class="stat-card bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-2 h-full bg-green-500"></div>
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 bg-green-50 text-green-500 rounded-2xl flex items-center justify-center text-2xl">💰</div>
                        <p class="text-slate-400 font-bold text-sm">إجمالي المبيعات</p>
                    </div>
                    <h3 class="text-3xl font-black text-slate-800"><?php echo number_format($total_sales, 2); ?> <small class="text-xs text-slate-400">د.ج</small></h3>
                </div>

                <div class="stat-card bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-2 h-full bg-red-500"></div>
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 bg-red-50 text-red-500 rounded-2xl flex items-center justify-center text-2xl">💸</div>
                        <p class="text-slate-400 font-bold text-sm">إجمالي المصاريف</p>
                    </div>
                    <h3 class="text-3xl font-black text-slate-800"><?php echo number_format($total_expenses, 2); ?> <small class="text-xs text-slate-400">د.ج</small></h3>
                </div>

                <div class="stat-card bg-slate-900 p-8 rounded-[2.5rem] shadow-xl text-white relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-2 h-full bg-orange-500"></div>
                    <div class="flex items-center gap-4 mb-4">
                        <div class="w-12 h-12 bg-orange-500/20 text-orange-500 rounded-2xl flex items-center justify-center text-2xl">📈</div>
                        <p class="text-slate-400 font-bold text-sm">صافي الأرباح</p>
                    </div>
                    <h3 class="text-3xl font-black text-orange-500"><?php echo number_format($total_profit, 2); ?> <small class="text-xs text-white/50">د.ج</small></h3>
                </div>

            </div>

            <div class="bg-white p-6 md:p-10 rounded-[3rem] border border-slate-100 shadow-sm">
                <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-10 gap-4">
                    <div>
                        <h2 class="text-xl font-black text-slate-800">منحنى تطور الأرباح</h2>
                        <p class="text-slate-400 text-xs font-bold">مقارنة شهرية للأداء المالي</p>
                    </div>
                    <div class="flex gap-2">
                        <span class="flex items-center gap-2 text-xs font-bold text-slate-500 bg-slate-50 px-3 py-1.5 rounded-full">
                            <span class="w-2 h-2 rounded-full bg-orange-500"></span> الأرباح الصافية
                        </span>
                    </div>
                </div>
                
                <div class="h-[400px] w-full">
                    <canvas id="profitChart"></canvas>
                </div>
            </div>

        </div>
    </main>

    <script>
        // إعداد الرسم البياني باستخدام Chart.js
        const ctx = document.getElementById('profitChart').getContext('2d');
        
        // تدرج لوني للمنحنى
        const gradient = ctx.createLinearGradient(0, 0, 0, 400);
        gradient.addColorStop(0, 'rgba(249, 115, 22, 0.4)');
        gradient.addColorStop(1, 'rgba(249, 115, 22, 0)');

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: <?php echo json_encode($months_labels); ?>,
                datasets: [{
                    label: 'الربح الصافي',
                    data: <?php echo json_encode($monthly_profits); ?>,
                    borderColor: '#f97316',
                    backgroundColor: gradient,
                    borderWidth: 5,
                    fill: true,
                    tension: 0.4, // لجعل المنحنى ناعم
                    pointBackgroundColor: '#fff',
                    pointBorderColor: '#f97316',
                    pointBorderWidth: 3,
                    pointRadius: 6,
                    pointHoverRadius: 8
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#1e293b',
                        titleFont: { family: 'Cairo', size: 14 },
                        bodyFont: { family: 'Cairo', size: 13 },
                        padding: 12,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return ' الربح: ' + context.parsed.y.toLocaleString() + ' د.ج';
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        grid: { borderDash: [5, 5], color: '#f1f5f9' },
                        ticks: { font: { family: 'Cairo', size: 11 }, color: '#94a3b8' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Cairo', size: 11 }, color: '#94a3b8' }
                    }
                }
            }
        });
    </script>
</body>
</html>