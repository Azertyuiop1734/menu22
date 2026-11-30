<div class="lg:hidden fixed top-4 right-4 z-[1001] no-print">
    <button onclick="toggleSidebar()" class="bg-orange-500 text-white p-3 rounded-2xl shadow-lg hover:scale-105 active:scale-95 transition-all">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16m-7 6h7" />
        </svg>
    </button>
</div>

<aside id="sidebar" class="fixed inset-y-0 right-0 z-[1050] w-72 bg-white shadow-2xl transform translate-x-full lg:translate-x-0 transition-transform duration-300 ease-in-out border-l border-slate-100 no-print">
    
    <div class="lg:hidden absolute top-4 left-4">
        <button onclick="toggleSidebar()" class="p-2 text-slate-400 hover:text-orange-500 transition-colors">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
            </svg>
        </button>
    </div>

    <div class="p-8 h-full flex flex-col mt-4 lg:mt-0">
        <div class="flex items-center gap-3 mb-10 px-2">
            <div class="bg-gradient-to-br from-orange-400 to-orange-600 text-white p-2.5 rounded-2xl text-2xl shadow-lg shadow-orange-100">
                👨‍🍳
            </div>
            <div>
                <h2 class="text-xl font-black text-slate-800 leading-none"> <span class="text-orange-500">POS SYSTEM</span></h2>
                <span class="text-[10px] text-slate-400 font-bold tracking-widest uppercase">Kitchen System</span>
            </div>
        </div>

        <nav class="space-y-1 flex-grow overflow-y-auto custom-scrollbar">
            <?php
            $current_page = basename($_SERVER['PHP_SELF']);
            function isActive($page, $current) {
                return $page == $current ? 'bg-orange-50 text-orange-600 shadow-sm' : 'text-slate-500 hover:bg-slate-50 hover:text-orange-500';
            }
            ?>

            <a href="home_page.php" class="flex items-center gap-4 p-4 rounded-2xl font-bold transition-all <?php echo isActive('home_page.php', $current_page); ?>">
                <span class="text-xl">🏠</span> الصفحة الرئيسية
            </a>
             <a href="create_invoice.php" class="flex items-center gap-4 p-4 rounded-2xl font-bold transition-all <?php echo isActive('create_invoice.php', $current_page); ?>">
                <span class="text-xl">🏠</span> انشاء فاتورة 
            </a>
            <a href="types.php" class="flex items-center gap-4 p-4 rounded-2xl font-bold transition-all <?php echo isActive('types.php', $current_page); ?>">
                <span class="text-xl">📂</span> قائمة الأنواع
            </a>
 <a href="order_archive.php" class="flex items-center gap-4 p-4 rounded-2xl font-bold transition-all <?php echo isActive('order_archive.php', $current_page); ?>">
    <span class="text-xl">🗄️</span> أرشيف الطلبيات
</a>
            <a href="tables_list.php" class="flex items-center gap-4 p-4 rounded-2xl font-bold transition-all <?php echo isActive('tables_list.php', $current_page); ?>">
                <span class="text-xl">🪑</span> إدارة الطاولات
            </a>
 <a href="expenses.php" class="flex items-center gap-4 p-4 rounded-2xl font-bold transition-all <?php echo isActive('expenses.php', $current_page); ?>">
    <span class="text-xl">💸</span> إدارة المصاريف
</a>
 <a href="expensesstatics.php" class="flex items-center gap-4 p-4 rounded-2xl font-bold transition-all <?php echo isActive('expensesstatics.php', $current_page); ?>">
    <span class="text-xl">💸</span> الاحصائيات 
</a>
            <hr class="my-4 border-slate-50">

            <a href="add_type.php" class="flex items-center gap-4 p-4 rounded-2xl font-bold transition-all <?php echo isActive('add_type.php', $current_page); ?>">
                <span class="text-xl">🏷️</span> إضافة نوع
            </a>

            <a href="add_section.php" class="flex items-center gap-4 p-4 rounded-2xl font-bold transition-all <?php echo isActive('add_section.php', $current_page); ?>">
                <span class="text-xl">✨</span> إضافة صنف جديد
            </a>

            <a href="add_table.php" class="flex items-center gap-4 p-4 rounded-2xl font-bold transition-all <?php echo isActive('add_table.php', $current_page); ?>">
                <span class="text-xl">➕</span> إضافة طاولة
            </a>
                 <a href="logout.php" class="flex items-center gap-4 p-4 rounded-2xl font-bold transition-all text-red-500 hover:bg-red-50 mt-2">
                <span class="text-xl">🚪</span> تسجيل الخروج
            </a>
        </nav>


        <div class="mt-auto pt-6">
            <div class="p-4 bg-slate-50 rounded-[2rem] border border-slate-100">
                <div class="flex items-center gap-3">
                    <div class="relative">
                        <div class="w-10 h-10 rounded-full bg-orange-100 flex items-center justify-center text-xl">👤</div>
                        <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-white rounded-full"></div>
                    </div>
                    <div>
                        <p class="text-xs font-black text-slate-800">Abdel Malek Louth</p>
                        <p class="text-[9px] text-slate-400 font-bold uppercase tracking-tighter">المدير العام</p>
                    </div>
                </div>
            </div>
        </div>
     
    </div>
</aside>

<div id="sidebar-overlay" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-900/60 z-[1040] hidden lg:hidden backdrop-blur-sm transition-all duration-300 opacity-0"></div>

<script>
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        const body = document.body;

        if (sidebar.classList.contains('translate-x-full')) {
            // فتح السايد بار
            sidebar.classList.remove('translate-x-full');
            overlay.classList.remove('hidden');
            setTimeout(() => overlay.classList.add('opacity-100'), 10);
            body.style.overflow = 'hidden'; // منع السكرول في الخلفية
        } else {
            // إغلاق السايد بار
            sidebar.classList.add('translate-x-full');
            overlay.classList.remove('opacity-100');
            setTimeout(() => {
                overlay.classList.add('hidden');
            }, 300);
            body.style.overflow = 'auto'; // إعادة السكرول
        }
    }
</script>

<style>
    /* تحسين شكل السكرول بار داخل السايد بار */
    .custom-scrollbar::-webkit-scrollbar { width: 4px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: transparent; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #f1f5f9; border-radius: 10px; }

    @media (min-width: 1024px) {
        .main-content { margin-right: 18rem; }
    }

    @media print {
        #sidebar, #sidebar-overlay, .lg\:hidden { display: none !important; }
        .main-content { margin-right: 0 !important; }
    }
</style>