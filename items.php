<?php
session_start();
if (!isset($_SESSION['admin_logged_in'])) {
    header("Location: login.php");
    exit();
}
?>
<?php
include 'db.php';
$type_id = $_GET['type_id'];

/* حذف صنف */
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    $conn->query("DELETE FROM items WHERE id=$id");
    header("Location: items.php?type_id=".$type_id);
    exit();
}

/* تعديل صنف */
if(isset($_POST['update'])){
    $id = $_POST['id'];
    $name = $_POST['name'];
    $details = $_POST['details'];
    $price = $_POST['price'];

    if($_FILES['image']['name']!=""){
        $image = time()."_".$_FILES['image']['name'];
        move_uploaded_file($_FILES['image']['tmp_name'],"uploads/".$image);
        $stmt=$conn->prepare("UPDATE items SET name=?,details=?,price=?,image=? WHERE id=?");
        $stmt->bind_param("ssdsi",$name,$details,$price,$image,$id);
    }else{
        $stmt=$conn->prepare("UPDATE items SET name=?,details=?,price=? WHERE id=?");
        $stmt->bind_param("ssdi",$name,$details,$price,$id);
    }
    $stmt->execute();
    header("Location: items.php?type_id=".$type_id);
    exit();
}

$items=$conn->query("SELECT * FROM items WHERE type_id=$type_id");
?>

<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
       <link rel="icon" type="image/png" href="logo.png">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>إدارة الأصناف</title>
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
        .item-card:hover { transform: translateY(-8px); transition: 0.3s ease; }
        .modal-animate { animation: fadeInScale 0.3s ease-out; }
        @keyframes fadeInScale {
            from { opacity: 0; transform: scale(0.9); }
            to { opacity: 1; transform: scale(1); }
        }
    </style>
</head>

<body class="min-h-screen pb-20">

    <div class="bg-white/80 backdrop-blur-md shadow-sm sticky top-0 z-40 border-b">
        <div class="container mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-4">
                <a href="types.php" class="p-2 hover:bg-gray-100 rounded-full transition-colors text-gray-600">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                </a>
                <h1 class="text-2xl font-black text-gray-800">الأصناف والوجبات</h1>
            </div>

            <a href="add_section.php?type_id=<?php echo $type_id; ?>" class="bg-orange-600 hover:bg-orange-700 text-white px-5 py-2.5 rounded-2xl font-bold flex items-center gap-2 shadow-lg shadow-orange-200 transition-all transform hover:scale-105">
                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4" />
                </svg>
                إضافة صنف
            </a>
        </div>
    </div>

    <div class="container mx-auto px-6 mt-10">
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-8">
            <?php while($row=$items->fetch_assoc()){ ?>
                <div class="bg-white rounded-3xl shadow-md overflow-hidden item-card animate__animated animate__zoomIn border border-gray-50">
                    <div class="relative">
                        <img src="uploads/<?php echo $row['image']; ?>" class="w-full h-48 object-cover">
                        <div class="absolute top-3 left-3 bg-white/90 backdrop-blur px-3 py-1 rounded-full shadow-sm">
                            <span class="text-orange-600 font-bold text-sm"><?php echo $row['price']; ?> DA</span>
                        </div>
                    </div>

                    <div class="p-5">
                        <h2 class="font-bold text-xl text-gray-800 mb-2"><?php echo $row['name']; ?></h2>
                        <p class="text-gray-500 text-sm line-clamp-2 mb-4 h-10"><?php echo $row['details']; ?></p>

                        <div class="flex gap-2">
                            <button onclick="openEdit(<?php echo $row['id']; ?>, '<?php echo addslashes($row['name']); ?>', '<?php echo addslashes($row['details']); ?>', <?php echo $row['price']; ?>)"
                                    class="flex-1 bg-amber-50 hover:bg-amber-100 text-amber-700 font-bold py-2.5 rounded-xl transition-colors flex items-center justify-center gap-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                                تعديل
                            </button>
                            <button onclick="deleteItem(<?php echo $row['id']; ?>)"
                                    class="p-2.5 bg-red-50 hover:bg-red-100 text-red-500 rounded-xl transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
            <?php } ?>
        </div>
    </div>

    <div id="editModal" class="fixed inset-0 bg-gray-900/60 backdrop-blur-sm hidden justify-center items-center z-50 p-4">
        <div class="bg-white rounded-3xl w-full max-w-md shadow-2xl modal-animate overflow-hidden">
            <div class="bg-orange-500 p-6 text-white text-center">
                <h2 class="text-2xl font-bold">تعديل بيانات الصنف</h2>
                <p class="text-orange-100 text-sm mt-1">قم بتحديث معلومات الوجبة بدقة</p>
            </div>
            
            <form method="POST" enctype="multipart/form-data" class="p-8">
                <input type="hidden" name="id" id="edit_id">
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">اسم الصنف</label>
                        <input type="text" name="name" id="edit_name" class="w-full bg-gray-50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-orange-500 p-3 rounded-xl transition-all" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">الوصف / التفاصيل</label>
                        <textarea name="details" id="edit_details" rows="3" class="w-full bg-gray-50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-orange-500 p-3 rounded-xl transition-all" required></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">السعر (DA)</label>
                        <input type="number" step="0.01" name="price" id="edit_price" class="w-full bg-gray-50 border-none ring-1 ring-gray-200 focus:ring-2 focus:ring-orange-500 p-3 rounded-xl transition-all" required>
                    </div>

                    <div>
                        <label class="block text-sm font-bold text-gray-700 mb-1">تغيير الصورة (اختياري)</label>
                        <input type="file" name="image" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-orange-50 file:text-orange-700 hover:file:bg-orange-100 cursor-pointer">
                    </div>
                </div>

                <div class="flex gap-3 mt-8">
                    <button name="update" class="flex-1 bg-orange-600 hover:bg-orange-700 text-white font-bold py-3 rounded-xl shadow-lg shadow-orange-200 transition-all">
                        تحديث البيانات
                    </button>
                    <button type="button" onclick="closeModal()" class="px-6 py-3 bg-gray-100 hover:bg-gray-200 text-gray-600 font-bold rounded-xl transition-all">
                        إلغاء
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
    function deleteItem(id){
        Swal.fire({
            title: "حذف الصنف؟",
            text: "هل أنت متأكد من حذف هذه الوجبة نهائياً؟",
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#ef4444",
            confirmButtonText: "نعم، احذف",
            cancelButtonText: "تراجع",
            reverseButtons: true
        }).then((result)=>{
            if(result.isConfirmed){
                window.location="items.php?type_id=<?php echo $type_id; ?>&delete="+id;
            }
        });
    }

    function openEdit(id, name, details, price){
        document.getElementById("edit_id").value = id;
        document.getElementById("edit_name").value = name;
        document.getElementById("edit_details").value = details;
        document.getElementById("edit_price").value = price;

        const modal = document.getElementById("editModal");
        modal.classList.remove("hidden");
        modal.classList.add("flex");
    }

    function closeModal(){
        const modal = document.getElementById("editModal");
        modal.classList.add("hidden");
        modal.classList.remove("flex");
    }

    // إغلاق النافذة عند الضغط خارجها
    window.onclick = function(event) {
        const modal = document.getElementById("editModal");
        if (event.target == modal) {
            closeModal();
        }
    }
    </script>
</body>
</html>